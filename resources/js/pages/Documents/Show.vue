<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import type { DocumentStatus } from '@/lib/financial-documents';
import { documentStatus } from '@/lib/financial-documents';

type Source = { page: number; line: number };
type Field = { value: string | number; source: Source };
type Snapshot = {
    competence: string;
    due_date: string | null;
    amount_cents: number | null;
};
type Extraction = {
    fields: Record<string, Field | undefined>;
    components: { label: string; amount_cents: number; source: Source }[];
    movements: {
        date: string;
        status: 'posted' | 'scheduled';
        amount_cents: number;
        reference: string;
        description: string;
        source: Source;
    }[];
    unreadable_rows: number;
};

const props = defineProps<{
    document: {
        id: number;
        original_name: string;
        status: DocumentStatus;
        kind: 'bill' | 'statement' | null;
        extraction: Extraction | null;
        review: { before?: Snapshot; after?: Snapshot } | null;
    };
    obligations: (Snapshot & {
        id: number;
        name: string;
        sources: { id: number; original_name: string }[];
    })[];
    statement_accounts: { id: number; name: string }[];
    statement_import: {
        account_id: number;
        account_name: string;
        unresolved_rows: {
            page: number;
            line: number;
            reference: string;
            reason: string;
        }[];
    } | null;
}>();

defineOptions({
    layout: { breadcrumbs: [{ title: 'Documentos', href: '/documentos' }] },
});

const base = `/documentos/${props.document.id}`;
const currency = new Intl.NumberFormat('pt-BR', {
    style: 'currency',
    currency: 'BRL',
});
const fieldLabels: Record<string, string> = {
    competence: 'Competência',
    due_date: 'Vencimento',
    amount_cents: 'Valor individual',
    coverage_start: 'Início da cobertura',
    coverage_end: 'Fim da cobertura',
};
const fields = props.document.extraction?.fields;
const extractedAmount = fields?.amount_cents?.value;
const form = useForm({
    obligation_id: '',
    competence: String(fields?.competence?.value ?? ''),
    due_date: String(fields?.due_date?.value ?? ''),
    amount:
        typeof extractedAmount === 'number'
            ? (extractedAmount / 100).toFixed(2).replace('.', ',')
            : '',
});
const action = useForm({});
const registerStatement = useForm({ account_id: '' });
const createAccount = useForm({ name: '' });
const statementMonth = computed(() =>
    String(
        props.document.extraction?.fields.coverage_start?.value ??
            props.document.extraction?.movements[0]?.date ??
            '',
    ).slice(0, 7),
);
const selected = computed(() =>
    props.obligations.find(
        (obligation) => String(obligation.id) === form.obligation_id,
    ),
);
const difference = computed(() => {
    const previous = selected.value?.amount_cents;
    if (
        previous == null ||
        !/^[0-9]{1,12}(?:[,.][0-9]{1,2})?$/.test(form.amount)
    )
        return null;
    const [reais = '', cents = ''] = form.amount.split(/[,.]/);
    return Number(reais + cents.padEnd(2, '0')) - previous;
});

function money(cents: number | null) {
    return cents === null ? 'Desconhecido' : currency.format(cents / 100);
}

function date(value: string | null) {
    return value ? value.split('-').reverse().join('/') : 'Desconhecido';
}

function location(source: Source) {
    return `Página ${source.page}, linha ${source.line}`;
}
</script>

<template>
    <Head :title="document.original_name" />
    <div class="mx-auto w-full max-w-4xl space-y-5 p-4 sm:p-7">
        <Link href="/documentos" class="text-sm underline"
            >Voltar para documentos</Link
        >
        <header class="flex flex-wrap items-start justify-between gap-3">
            <div class="min-w-0">
                <h1
                    class="text-2xl font-semibold tracking-tight [overflow-wrap:anywhere]"
                >
                    {{ document.original_name }}
                </h1>
                <p class="text-muted-foreground mt-1 text-sm" role="status">
                    {{ documentStatus[document.status] }}
                </p>
            </div>
            <a
                :href="`${base}/arquivo`"
                class="rounded-lg border px-3 py-2 text-sm"
                >Baixar PDF</a
            >
        </header>

        <section
            v-if="document.status === 'queued'"
            class="rounded-xl border p-4"
        >
            <Link :href="base" class="text-sm underline">Atualizar status</Link>
        </section>
        <section
            v-else-if="document.status === 'unsupported'"
            class="space-y-2 rounded-xl border p-4"
        >
            <p>
                Use um PDF digital no layout sintético do FinSight ou continue
                pelo cadastro manual.
            </p>
            <Link href="/dashboard" class="text-sm underline"
                >Continuar no cadastro manual</Link
            >
        </section>
        <section
            v-else-if="document.status === 'failed'"
            class="space-y-3 rounded-xl border p-4"
        >
            <p>
                O processamento falhou. Tente novamente ou continue pelo
                cadastro manual.
            </p>
            <div class="flex flex-wrap items-center gap-4 text-sm">
                <button
                    type="button"
                    :disabled="action.processing"
                    class="rounded-lg border px-3 py-2"
                    @click="action.post(`${base}/reprocessar`)"
                >
                    Tentar novamente
                </button>
                <Link href="/dashboard" class="underline">Cadastro manual</Link>
            </div>
        </section>

        <section
            v-if="document.extraction"
            class="bg-card text-card-foreground space-y-4 rounded-xl border p-5"
        >
            <h2 class="text-lg font-semibold">Dados extraídos</h2>
            <dl class="grid gap-3 sm:grid-cols-3">
                <template
                    v-for="key in document.kind === 'bill'
                        ? ['competence', 'due_date', 'amount_cents']
                        : ['coverage_start', 'coverage_end']"
                    :key="key"
                >
                    <div>
                        <dt class="text-muted-foreground text-sm">
                            {{ fieldLabels[key] }}
                        </dt>
                        <dd>
                            {{
                                key === 'amount_cents'
                                    ? money(
                                          Number.isInteger(
                                              document.extraction.fields[key]
                                                  ?.value,
                                          )
                                              ? Number(
                                                    document.extraction.fields[
                                                        key
                                                    ]?.value,
                                                )
                                              : null,
                                      )
                                    : date(
                                          String(
                                              document.extraction.fields[key]
                                                  ?.value ?? '',
                                          ),
                                      )
                            }}
                        </dd>
                        <p
                            v-if="document.extraction.fields[key]"
                            class="text-muted-foreground text-xs"
                        >
                            {{
                                location(document.extraction.fields[key].source)
                            }}
                        </p>
                    </div>
                </template>
            </dl>

            <div v-if="document.extraction.components.length" class="space-y-2">
                <h3 class="font-medium">Componentes da cobrança individual</h3>
                <ul class="divide-y rounded-lg border">
                    <li
                        v-for="component in document.extraction.components"
                        :key="`${component.source.page}:${component.source.line}`"
                        class="flex flex-wrap justify-between gap-2 p-3 text-sm"
                    >
                        <div>
                            {{ component.label }}
                            <span class="text-muted-foreground ml-2 text-xs">{{
                                location(component.source)
                            }}</span>
                        </div>
                        <span>{{ money(component.amount_cents) }}</span>
                    </li>
                </ul>
            </div>

            <div v-if="document.kind === 'statement'" class="space-y-2">
                <p
                    v-if="document.extraction.unreadable_rows"
                    role="status"
                    class="text-sm"
                >
                    {{ document.extraction.unreadable_rows }} linha(s) sem dados
                    suficientes. Confira o PDF.
                </p>
                <p
                    v-if="!document.extraction.movements.length"
                    class="text-muted-foreground text-sm"
                >
                    Nenhum débito legível neste layout.
                </p>
                <ul v-else class="divide-y rounded-lg border">
                    <li
                        v-for="movement in document.extraction.movements"
                        :key="`${movement.source.page}:${movement.source.line}`"
                        class="flex flex-wrap justify-between gap-3 p-3 text-sm"
                    >
                        <div>
                            <p class="font-medium">
                                {{ movement.description || 'Débito' }}
                            </p>
                            <p class="text-muted-foreground">
                                {{ date(movement.date) }} ·
                                {{
                                    movement.status === 'posted'
                                        ? 'Efetivado'
                                        : 'Agendado'
                                }}<template v-if="movement.reference">
                                    · {{ movement.reference }}</template
                                >
                            </p>
                            <p class="text-muted-foreground text-xs">
                                {{ location(movement.source) }}
                            </p>
                        </div>
                        <span>{{ money(movement.amount_cents) }}</span>
                    </li>
                </ul>
            </div>
        </section>

        <form
            v-if="document.status === 'ready' && document.kind === 'bill'"
            class="bg-card text-card-foreground space-y-4 rounded-xl border p-5"
            @submit.prevent="form.post(`${base}/revisao`)"
        >
            <h2 class="text-lg font-semibold">Revisar e vincular boleto</h2>
            <p v-if="obligations.length === 0" class="text-sm">
                Cadastre uma obrigação para vincular este boleto.
                <Link href="/dashboard" class="underline"
                    >Ir para obrigações</Link
                >
            </p>
            <div v-else class="space-y-3">
                <label for="obligation" class="block text-sm font-medium"
                    >Obrigação</label
                >
                <select
                    id="obligation"
                    v-model="form.obligation_id"
                    required
                    class="bg-background w-full rounded-lg border p-2"
                >
                    <option value="">Selecione uma obrigação</option>
                    <option
                        v-for="obligation in obligations"
                        :key="obligation.id"
                        :value="String(obligation.id)"
                    >
                        {{ obligation.name }} ·
                        {{ date(obligation.competence) }}
                    </option>
                </select>
                <div
                    v-if="selected"
                    class="space-y-2 rounded-lg border p-3 text-sm"
                >
                    <p>
                        Valor atual {{ money(selected.amount_cents) }}.
                        Vencimento atual {{ date(selected.due_date) }}.
                    </p>
                    <p v-if="difference !== null">
                        Diferença no valor {{ money(difference) }}.
                    </p>
                    <ul
                        v-if="selected.sources.length"
                        class="flex flex-wrap gap-3"
                    >
                        <li v-for="source in selected.sources" :key="source.id">
                            <Link
                                :href="`/documentos/${source.id}`"
                                class="underline"
                                >{{ source.original_name }}</Link
                            >
                        </li>
                    </ul>
                </div>
                <div class="grid gap-3 sm:grid-cols-3">
                    <label class="text-sm font-medium"
                        >Competência<input
                            v-model="form.competence"
                            type="month"
                            required
                            class="bg-background mt-1 block w-full rounded-lg border p-2"
                    /></label>
                    <label class="text-sm font-medium"
                        >Valor individual em R$<input
                            v-model="form.amount"
                            inputmode="decimal"
                            maxlength="15"
                            required
                            class="bg-background mt-1 block w-full rounded-lg border p-2"
                    /></label>
                    <label class="text-sm font-medium"
                        >Vencimento<input
                            v-model="form.due_date"
                            type="date"
                            required
                            class="bg-background mt-1 block w-full rounded-lg border p-2"
                    /></label>
                </div>
                <ul
                    v-if="form.hasErrors"
                    role="alert"
                    class="text-destructive space-y-1 text-sm"
                >
                    <li v-for="(message, key) in form.errors" :key="key">
                        {{ message }}
                    </li>
                </ul>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="bg-primary text-primary-foreground rounded-lg px-4 py-2 text-sm font-medium disabled:opacity-60"
                >
                    Confirmar vínculo
                </button>
            </div>
        </form>

        <form
            v-if="document.status === 'ready' && document.kind === 'statement'"
            @submit.prevent="action.post(`${base}/revisao`)"
        >
            <button
                type="submit"
                :disabled="action.processing"
                class="bg-primary text-primary-foreground rounded-lg px-4 py-2 text-sm font-medium disabled:opacity-60"
            >
                Confirmar revisão do extrato
            </button>
        </form>

        <section
            v-if="
                document.status === 'reviewed' && document.kind === 'statement'
            "
            class="space-y-4 rounded-xl border p-4"
        >
            <h2 class="font-semibold">Conta corrente do extrato</h2>
            <template v-if="statement_import">
                <p class="text-sm">
                    Registrado em {{ statement_import.account_name }}.
                </p>
                <ul
                    v-if="statement_import.unresolved_rows.length"
                    class="space-y-2 text-sm"
                >
                    <li
                        v-for="row in statement_import.unresolved_rows"
                        :key="`${row.page}:${row.line}`"
                    >
                        {{ row.reference || 'Sem referência' }} ·
                        {{ location(row) }} · {{ row.reason }}
                    </li>
                </ul>
                <Link
                    :href="`/mensal?account_id=${statement_import.account_id}&month=${statementMonth}`"
                    class="text-sm underline"
                    >Ver extrato na visão mensal</Link
                >
            </template>
            <template v-else>
                <form
                    v-if="statement_accounts.length"
                    class="space-y-3"
                    @submit.prevent="registerStatement.post(`${base}/extrato`)"
                >
                    <label
                        for="statement-account"
                        class="block text-sm font-medium"
                        >Conta existente</label
                    >
                    <select
                        id="statement-account"
                        v-model="registerStatement.account_id"
                        required
                        class="bg-background w-full rounded-lg border p-2"
                    >
                        <option value="">Selecione a conta</option>
                        <option
                            v-for="account in statement_accounts"
                            :key="account.id"
                            :value="String(account.id)"
                        >
                            {{ account.name }}
                        </option>
                    </select>
                    <p
                        v-if="registerStatement.errors.account_id"
                        role="alert"
                        class="text-destructive text-sm"
                    >
                        {{ registerStatement.errors.account_id }}
                    </p>
                    <button
                        type="submit"
                        :disabled="registerStatement.processing"
                        class="bg-primary text-primary-foreground rounded-lg px-4 py-2 text-sm"
                    >
                        Registrar extrato
                    </button>
                </form>
                <form
                    class="space-y-3"
                    @submit.prevent="
                        createAccount.post(`${base}/extrato/conta`)
                    "
                >
                    <label
                        for="new-statement-account"
                        class="block text-sm font-medium"
                        >Nome da nova conta corrente</label
                    >
                    <input
                        id="new-statement-account"
                        v-model="createAccount.name"
                        maxlength="120"
                        required
                        class="bg-background w-full rounded-lg border p-2"
                    />
                    <p
                        v-if="createAccount.hasErrors"
                        role="alert"
                        class="text-destructive text-sm"
                    >
                        {{ Object.values(createAccount.errors)[0] }}
                    </p>
                    <button
                        type="submit"
                        :disabled="createAccount.processing"
                        class="rounded-lg border px-4 py-2 text-sm"
                    >
                        Criar conta e registrar
                    </button>
                </form>
            </template>
        </section>

        <section
            v-if="document.review?.before && document.review?.after"
            class="space-y-2 rounded-xl border p-4"
        >
            <h2 class="font-semibold">Revisão confirmada</h2>
            <p class="text-sm">
                Antes: {{ money(document.review.before.amount_cents) }} ·
                vencimento {{ date(document.review.before.due_date) }}.
            </p>
            <p class="text-sm">
                Confirmado: {{ money(document.review.after.amount_cents) }} ·
                vencimento {{ date(document.review.after.due_date) }}.
            </p>
            <Link href="/dashboard" class="text-sm underline"
                >Ver obrigações</Link
            >
        </section>
    </div>
</template>
