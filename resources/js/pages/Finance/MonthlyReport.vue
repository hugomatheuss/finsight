<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

type Source = {
    document_id: number;
    name: string | null;
    page: number;
    line: number;
};
type Transaction = {
    id: number;
    date: string;
    status: 'posted' | 'scheduled';
    reference: string;
    description: string;
    amount_cents: number;
    sources: Source[];
};
type Obligation = {
    id: number;
    name: string;
    amount_cents: number | null;
    due_date: string;
    payment: Transaction | null;
    candidates: (Transaction & { description_matches: boolean })[];
};
type Page<T> = {
    data: T[];
    prev_page_url: string | null;
    next_page_url: string | null;
};
type Recommendation = {
    id: string;
    title: string;
    detail: string;
    href: string;
    action: string;
    count?: number;
    unknown_values?: number;
    amount_cents?: string;
    periods?: { start: string; end: string }[];
};

const props = defineProps<{
    month: string;
    accounts: { id: number; name: string }[];
    account_id: number | null;
    recommendations: Recommendation[];
    competence: { amount_cents: string; count: number; unknown_values: number };
    due: {
        amount_cents: string;
        pending_cents: string;
        unknown_values: number;
        obligations: Page<Obligation>;
    };
    cash: {
        outflow_cents: string;
        posted_count: number;
        transactions: Page<Transaction>;
        coverage: {
            status: 'full' | 'partial' | 'unknown';
            periods: { start: string; end: string }[];
        };
    };
}>();

defineOptions({
    layout: { breadcrumbs: [{ title: 'Visão mensal', href: '/mensal' }] },
});

const period = ref(props.month);
const account = ref(props.account_id === null ? '' : String(props.account_id));
const selected = ref<Record<number, string>>({});
const submittedId = ref<number | null>(null);
const confirmation = useForm({ transaction_id: '' });
const currency = new Intl.NumberFormat('pt-BR', {
    style: 'currency',
    currency: 'BRL',
});
const coverageLabel = {
    full: 'Completa',
    partial: 'Parcial',
    unknown: 'Desconhecida',
};

function filters() {
    router.get(
        '/mensal',
        { month: period.value, account_id: account.value || undefined },
        { preserveScroll: true },
    );
}

function confirm(id: number) {
    const transaction = selected.value[id];
    if (!transaction) return;
    submittedId.value = id;
    confirmation.transaction_id = transaction;
    confirmation.post(`/obrigacoes/${id}/conciliar`, { preserveScroll: true });
}

function money(cents: string | number | null) {
    if (cents === null) return 'Desconhecido';
    const amount = BigInt(cents);
    return currency
        .formatToParts(amount / 100n)
        .map((part) =>
            part.type === 'fraction'
                ? String(amount % 100n).padStart(2, '0')
                : part.value,
        )
        .join('');
}

function date(value: string) {
    return value.split('-').reverse().join('/');
}
</script>

<template>
    <Head title="Visão mensal" />
    <div class="mx-auto w-full max-w-6xl space-y-6 p-4 sm:p-7">
        <header class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-3xl font-semibold tracking-tight">Visão mensal</h1>
            <nav class="flex gap-4 text-sm underline" aria-label="Finanças">
                <Link href="/dashboard">Obrigações</Link>
                <Link href="/documentos">Documentos</Link>
            </nav>
        </header>

        <form
            class="bg-card text-card-foreground flex flex-wrap items-end gap-3 rounded-xl border p-4"
            @submit.prevent="filters"
        >
            <label for="report-month" class="text-sm font-medium"
                >Mês
                <input
                    id="report-month"
                    v-model="period"
                    type="month"
                    required
                    class="bg-background mt-1 block rounded-lg border p-2"
                />
            </label>
            <label
                v-if="accounts.length"
                for="report-account"
                class="text-sm font-medium"
                >Conta para caixa e conciliação
                <select
                    id="report-account"
                    v-model="account"
                    class="bg-background mt-1 block max-w-full rounded-lg border p-2"
                >
                    <option
                        v-for="item in accounts"
                        :key="item.id"
                        :value="String(item.id)"
                    >
                        {{ item.name }}
                    </option>
                </select>
            </label>
            <button
                type="submit"
                class="bg-primary text-primary-foreground rounded-lg px-4 py-2 text-sm font-medium"
            >
                Consultar
            </button>
        </form>

        <div class="grid gap-3 md:grid-cols-3">
            <section class="space-y-2 rounded-xl border p-4">
                <h2 class="text-muted-foreground text-sm font-medium">
                    Despesas por competência
                </h2>
                <p class="text-2xl font-semibold tabular-nums">
                    {{ money(competence.amount_cents) }}
                </p>
                <p class="text-sm">
                    {{ competence.count }} obrigação(ões)<template
                        v-if="competence.unknown_values"
                    >
                        · {{ competence.unknown_values }} sem valor</template
                    >
                </p>
            </section>
            <section class="space-y-2 rounded-xl border p-4">
                <h2 class="text-muted-foreground text-sm font-medium">
                    Obrigações com vencimento no mês
                </h2>
                <p class="text-2xl font-semibold tabular-nums">
                    {{ money(due.amount_cents) }}
                </p>
                <p class="text-sm">
                    Em aberto {{ money(due.pending_cents)
                    }}<template v-if="due.unknown_values">
                        · {{ due.unknown_values }} sem valor</template
                    >
                </p>
            </section>
            <section class="space-y-2 rounded-xl border p-4">
                <h2 class="text-muted-foreground text-sm font-medium">
                    Saídas observadas em caixa
                </h2>
                <p class="text-2xl font-semibold tabular-nums">
                    {{
                        cash.posted_count === 0 &&
                        cash.coverage.status === 'unknown'
                            ? 'Sem dados'
                            : money(cash.outflow_cents)
                    }}
                </p>
                <p v-if="account_id === null" class="text-sm">
                    Registre um extrato para acompanhar a cobertura.
                </p>
                <template v-else>
                    <p class="text-sm">
                        Cobertura
                        {{ coverageLabel[cash.coverage.status].toLowerCase() }}
                    </p>
                    <ul v-if="cash.coverage.periods.length" class="text-sm">
                        <li
                            v-for="range in cash.coverage.periods"
                            :key="range.start"
                        >
                            {{ date(range.start) }} a {{ date(range.end) }}
                        </li>
                    </ul>
                </template>
            </section>
        </div>

        <section
            v-if="recommendations.length"
            class="space-y-3"
            aria-labelledby="monthly-recommendations"
        >
            <h2 id="monthly-recommendations" class="text-lg font-semibold">
                Recomendações do mês
            </h2>
            <ul class="grid gap-3 md:grid-cols-2">
                <li
                    v-for="item in recommendations"
                    :key="item.id"
                    class="bg-card text-card-foreground flex flex-col gap-3 rounded-xl border p-4"
                >
                    <div class="space-y-1">
                        <h3 class="font-medium">{{ item.title }}</h3>
                        <p class="text-muted-foreground text-sm">
                            {{ item.detail }}
                        </p>
                    </div>
                    <div
                        v-if="
                            item.count !== undefined ||
                            item.amount_cents !== undefined ||
                            item.periods?.length
                        "
                        class="text-sm tabular-nums"
                    >
                        <p v-if="item.count !== undefined">
                            {{ item.count }}
                            {{ item.count === 1 ? 'despesa' : 'despesas' }}
                            <template v-if="item.unknown_values">
                                · {{ item.unknown_values }} sem valor</template
                            >
                        </p>
                        <p v-if="item.amount_cents !== undefined">
                            Valor registrado {{ money(item.amount_cents) }}
                        </p>
                        <ul v-if="item.periods?.length">
                            <li
                                v-for="range in item.periods"
                                :key="range.start"
                            >
                                {{ date(range.start) }} a {{ date(range.end) }}
                            </li>
                        </ul>
                    </div>
                    <a
                        v-if="item.href.startsWith('#')"
                        :href="item.href"
                        class="mt-auto self-start text-sm underline"
                        >{{ item.action }}</a
                    >
                    <Link
                        v-else
                        :href="item.href"
                        class="mt-auto self-start text-sm underline"
                        >{{ item.action }}</Link
                    >
                </li>
            </ul>
        </section>

        <section
            id="monthly-due"
            class="scroll-mt-4 space-y-3"
            aria-labelledby="monthly-due-heading"
        >
            <h2 id="monthly-due-heading" class="text-lg font-semibold">
                Vencimentos e conciliação
            </h2>
            <p
                v-if="!due.obligations.data.length"
                class="text-muted-foreground rounded-xl border p-4 text-sm"
            >
                Nenhuma obrigação com vencimento nesta página.
            </p>
            <ul v-else class="divide-y rounded-xl border">
                <li
                    v-for="obligation in due.obligations.data"
                    :key="obligation.id"
                    class="space-y-3 p-4"
                >
                    <div class="flex flex-wrap justify-between gap-2">
                        <div>
                            <h3 class="font-medium">{{ obligation.name }}</h3>
                            <p class="text-muted-foreground text-sm">
                                Vencimento {{ date(obligation.due_date) }} ·
                                {{
                                    obligation.payment
                                        ? 'Liquidada'
                                        : 'Em aberto'
                                }}
                            </p>
                        </div>
                        <span class="font-medium tabular-nums">{{
                            money(obligation.amount_cents)
                        }}</span>
                    </div>
                    <p v-if="obligation.payment" class="text-sm">
                        Débito {{ obligation.payment.reference }} em
                        {{ date(obligation.payment.date) }}.
                    </p>
                    <form
                        v-else-if="obligation.candidates.length"
                        class="space-y-2 rounded-lg border p-3"
                        @submit.prevent="confirm(obligation.id)"
                    >
                        <fieldset class="space-y-2">
                            <legend class="text-sm font-medium">
                                {{
                                    obligation.candidates.length > 1
                                        ? 'Há mais de um débito compatível. Confira as fontes antes de decidir.'
                                        : 'Débito candidato à conciliação'
                                }}
                            </legend>
                            <div
                                v-for="candidate in obligation.candidates"
                                :key="candidate.id"
                                class="bg-muted/40 space-y-1 rounded-lg p-2 text-sm"
                            >
                                <label class="flex items-start gap-2">
                                    <input
                                        v-model="selected[obligation.id]"
                                        type="radio"
                                        :name="`reconcile-${obligation.id}`"
                                        :value="String(candidate.id)"
                                        class="mt-1"
                                    />
                                    <span
                                        >{{
                                            candidate.description || 'Débito'
                                        }}
                                        · {{ candidate.reference }} ·
                                        {{ date(candidate.date) }} ·
                                        {{ money(candidate.amount_cents)
                                        }}<br />
                                        <span
                                            class="text-muted-foreground text-xs"
                                            >{{
                                                candidate.description_matches
                                                    ? 'A descrição contém o nome do compromisso.'
                                                    : 'Valor e mês coincidem. Confira o contexto do pagamento.'
                                            }}</span
                                        >
                                    </span>
                                </label>
                                <ul
                                    class="flex flex-wrap gap-x-3 gap-y-1 pl-5 text-xs underline"
                                >
                                    <li
                                        v-for="source in candidate.sources"
                                        :key="`${source.document_id}-${source.page}-${source.line}`"
                                    >
                                        <Link
                                            :href="`/documentos/${source.document_id}`"
                                            >{{ source.name }} · p.
                                            {{ source.page }}, linha
                                            {{ source.line }}</Link
                                        >
                                    </li>
                                </ul>
                            </div>
                        </fieldset>
                        <p
                            v-if="
                                submittedId === obligation.id &&
                                confirmation.errors.transaction_id
                            "
                            role="alert"
                            class="text-destructive text-sm"
                        >
                            {{ confirmation.errors.transaction_id }}
                        </p>
                        <button
                            type="submit"
                            :disabled="
                                confirmation.processing ||
                                !selected[obligation.id]
                            "
                            class="bg-primary text-primary-foreground rounded-lg px-3 py-2 text-sm disabled:opacity-60"
                        >
                            Confirmar baixa
                        </button>
                    </form>
                </li>
            </ul>
            <nav
                v-if="
                    due.obligations.prev_page_url ||
                    due.obligations.next_page_url
                "
                class="flex gap-4 text-sm underline"
                aria-label="Páginas de vencimentos"
            >
                <Link
                    v-if="due.obligations.prev_page_url"
                    :href="due.obligations.prev_page_url"
                    >Anterior</Link
                >
                <Link
                    v-if="due.obligations.next_page_url"
                    :href="due.obligations.next_page_url"
                    >Próxima</Link
                >
            </nav>
        </section>

        <section class="space-y-3" aria-labelledby="monthly-cash">
            <h2 id="monthly-cash" class="text-lg font-semibold">
                Movimentações da conta
            </h2>
            <p
                v-if="!cash.transactions.data.length"
                class="text-muted-foreground rounded-xl border p-4 text-sm"
            >
                Nenhuma movimentação nesta página.
            </p>
            <ul v-else class="divide-y rounded-xl border">
                <li
                    v-for="transaction in cash.transactions.data"
                    :key="transaction.id"
                    class="space-y-2 p-4"
                >
                    <div class="flex flex-wrap justify-between gap-2">
                        <div>
                            <h3 class="font-medium">
                                {{ transaction.description || 'Débito' }} ·
                                {{ transaction.reference }}
                            </h3>
                            <p class="text-muted-foreground text-sm">
                                {{ date(transaction.date) }} ·
                                {{
                                    transaction.status === 'posted'
                                        ? 'Efetivado'
                                        : 'Previsto'
                                }}
                            </p>
                        </div>
                        <span class="tabular-nums">{{
                            money(transaction.amount_cents)
                        }}</span>
                    </div>
                    <ul
                        class="flex flex-wrap gap-x-3 gap-y-1 text-xs underline"
                    >
                        <li
                            v-for="source in transaction.sources"
                            :key="`${source.document_id}-${source.page}-${source.line}`"
                        >
                            <Link :href="`/documentos/${source.document_id}`"
                                >{{ source.name }} · p. {{ source.page }}, linha
                                {{ source.line }}</Link
                            >
                        </li>
                    </ul>
                </li>
            </ul>
            <nav
                v-if="
                    cash.transactions.prev_page_url ||
                    cash.transactions.next_page_url
                "
                class="flex gap-4 text-sm underline"
                aria-label="Páginas de movimentações"
            >
                <Link
                    v-if="cash.transactions.prev_page_url"
                    :href="cash.transactions.prev_page_url"
                    >Anterior</Link
                >
                <Link
                    v-if="cash.transactions.next_page_url"
                    :href="cash.transactions.next_page_url"
                    >Próxima</Link
                >
            </nav>
        </section>
    </div>
</template>
