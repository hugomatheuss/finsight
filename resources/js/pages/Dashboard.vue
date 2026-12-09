<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { nextTick, ref } from 'vue';
import type { ExpenseImportance } from '@/lib/expense-importance';
import { expenseImportance } from '@/lib/expense-importance';
import { dashboard } from '@/routes';

type Obligation = {
    id: number;
    name: string;
    commitment_id: number;
    importance: ExpenseImportance;
    competence: string;
    amount_cents: number | null;
    due_date: string | null;
    reconciled: boolean;
};

const props = defineProps<{
    obligations: {
        data: Obligation[];
        prev_page_url: string | null;
        next_page_url: string | null;
    };
    filters: { month: string | null; importance: ExpenseImportance | null };
}>();

defineOptions({
    layout: { breadcrumbs: [{ title: 'Obrigações', href: dashboard() }] },
});

const editingId = ref<number | null>(null);
const filterMonth = ref(props.filters.month ?? '');
const filterImportance = ref<ExpenseImportance | ''>(props.filters.importance ?? '');
const priorityTarget = ref<number | null>(null);
const priorityForm = useForm<{ importance: ExpenseImportance }>({ importance: 'unclassified' });
const nameInput = ref<HTMLInputElement | null>(null);
const form = useForm({
    name: '',
    competence: '',
    amount: '',
    due_date: '',
});

const currency = new Intl.NumberFormat('pt-BR', {
    style: 'currency',
    currency: 'BRL',
});

const inputClass =
    'mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 focus-visible:outline-2 focus-visible:outline-ring';

function applyFilters() {
    router.get('/dashboard', {
        month: filterMonth.value || undefined,
        importance: filterImportance.value || undefined,
    });
}

function saveImportance(obligation: Obligation, event: Event) {
    const select = event.currentTarget as HTMLSelectElement;
    priorityTarget.value = obligation.commitment_id;
    priorityForm.importance = select.value as ExpenseImportance;
    priorityForm.patch(`/compromissos/${obligation.commitment_id}/importancia`, {
        preserveScroll: true,
        onError: () => {
            select.value = obligation.importance;
        },
    });
}

function clearForm() {
    editingId.value = null;
    form.name = '';
    form.competence = '';
    form.amount = '';
    form.due_date = '';
    form.clearErrors();
}

async function edit(obligation: Obligation) {
    editingId.value = obligation.id;
    form.name = obligation.name;
    form.competence = obligation.competence;
    form.amount =
        obligation.amount_cents === null
            ? ''
            : (obligation.amount_cents / 100).toFixed(2).replace('.', ',');
    form.due_date = obligation.due_date ?? '';
    form.clearErrors();

    await nextTick();
    nameInput.value?.focus();
}

function submit() {
    if (editingId.value === null) {
        form.post('/financial-obligations', { onSuccess: clearForm });
        return;
    }

    form.put(`/financial-obligations/${editingId.value}`, {
        onSuccess: clearForm,
    });
}

function formatDate(value: string) {
    return value.split('-').reverse().join('/');
}
</script>

<template>
    <Head title="Obrigações" />

    <div class="mx-auto w-full max-w-6xl space-y-7 p-4 sm:p-7">
        <header class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-3xl font-semibold tracking-tight">Obrigações</h1>
            <nav class="flex gap-4 text-sm underline" aria-label="Finanças">
                <Link href="/documentos">Documentos</Link>
                <Link href="/mensal">Visão mensal</Link>
            </nav>
        </header>

        <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_minmax(0,1.3fr)]">
            <section
                class="rounded-xl border bg-card p-5 text-card-foreground"
                aria-labelledby="obligation-form-title"
            >
                <h2 id="obligation-form-title" class="text-lg font-semibold">
                    {{ editingId === null ? 'Cadastrar despesa' : 'Editar despesa' }}
                </h2>

                <form
                    class="mt-4 flex flex-col gap-4"
                    :aria-busy="form.processing"
                    @submit.prevent="submit"
                >
                    <div>
                        <label for="commitment-name" class="text-sm font-medium">Nome do compromisso</label>
                        <input
                            id="commitment-name"
                            ref="nameInput"
                            v-model="form.name"
                            required
                            maxlength="120"
                            :class="inputClass"
                            :aria-invalid="Boolean(form.errors.name)"
                            :aria-describedby="form.errors.name ? 'name-error' : undefined"
                        />
                        <p v-if="form.errors.name" id="name-error" class="mt-1 text-sm text-destructive">
                            {{ form.errors.name }}
                        </p>
                    </div>

                    <div>
                        <label for="competence" class="text-sm font-medium">Mês de competência</label>
                        <input
                            id="competence"
                            v-model="form.competence"
                            type="month"
                            required
                            :class="inputClass"
                            :aria-invalid="Boolean(form.errors.competence)"
                            :aria-describedby="form.errors.competence ? 'competence-error' : undefined"
                        />
                        <p v-if="form.errors.competence" id="competence-error" class="mt-1 text-sm text-destructive">
                            {{ form.errors.competence }}
                        </p>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="amount" class="text-sm font-medium">Valor em R$ (opcional)</label>
                            <input
                                id="amount"
                                v-model="form.amount"
                                inputmode="decimal"
                                maxlength="15"
                                :class="inputClass"
                                :aria-invalid="Boolean(form.errors.amount)"
                                :aria-describedby="form.errors.amount ? 'amount-error' : undefined"
                            />
                            <p v-if="form.errors.amount" id="amount-error" class="mt-1 text-sm text-destructive">
                                {{ form.errors.amount }}
                            </p>
                        </div>

                        <div>
                            <label for="due-date" class="text-sm font-medium">Vencimento (opcional)</label>
                            <input
                                id="due-date"
                                v-model="form.due_date"
                                type="date"
                                :class="inputClass"
                                :aria-invalid="Boolean(form.errors.due_date)"
                                :aria-describedby="form.errors.due_date ? 'due-date-error' : undefined"
                            />
                            <p v-if="form.errors.due_date" id="due-date-error" class="mt-1 text-sm text-destructive">
                                {{ form.errors.due_date }}
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <button
                            type="submit"
                            class="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground disabled:opacity-60"
                            :disabled="form.processing"
                        >
                            {{ form.processing ? 'Salvando…' : 'Salvar despesa' }}
                        </button>
                        <button
                            v-if="editingId !== null"
                            type="button"
                            class="rounded-lg border px-4 py-2 text-sm"
                            :disabled="form.processing"
                            @click="clearForm"
                        >
                            Cancelar edição
                        </button>
                        <p v-if="form.recentlySuccessful" role="status" class="text-sm">Despesa salva.</p>
                    </div>
                </form>
            </section>

            <section aria-labelledby="registered-obligations">
                <h2 id="registered-obligations" class="mb-3 text-lg font-semibold">Despesas cadastradas</h2>
                <form class="mb-3 flex flex-wrap items-end gap-3 rounded-xl border p-3" @submit.prevent="applyFilters">
                    <label class="text-sm font-medium">
                        Competência
                        <input v-model="filterMonth" type="month" class="mt-1 block rounded-lg border bg-background p-2" />
                    </label>
                    <label class="text-sm font-medium">
                        Importância
                        <select v-model="filterImportance" class="mt-1 block rounded-lg border bg-background p-2">
                            <option value="">Todas</option>
                            <option v-for="(label, key) in expenseImportance" :key="key" :value="key">{{ label }}</option>
                        </select>
                    </label>
                    <button type="submit" class="rounded-lg border px-3 py-2 text-sm">Filtrar</button>
                    <Link v-if="filters.month || filters.importance" href="/dashboard" class="pb-2 text-sm underline">Limpar</Link>
                </form>
                <p v-if="obligations.data.length === 0" class="rounded-xl border p-5 text-sm text-muted-foreground">
                    Nenhuma despesa nesta página.
                </p>

                <ul v-else class="divide-y rounded-xl border">
                    <li v-for="obligation in obligations.data" :key="obligation.id" class="p-4">
                        <div class="flex flex-wrap items-start justify-between gap-x-4 gap-y-2">
                            <h3 class="min-w-0 font-medium [overflow-wrap:anywhere]">{{ obligation.name }}</h3>
                            <Link v-if="obligation.reconciled" href="/mensal" class="text-sm underline">Conciliada</Link>
                            <button
                                v-else
                                type="button"
                                class="rounded-lg border px-3 py-1 text-sm"
                                :aria-label="`Editar ${obligation.name}`"
                                :disabled="form.processing"
                                @click="edit(obligation)"
                            >
                                Editar
                            </button>
                        </div>
                        <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-3">
                            <div>
                                <dt class="text-muted-foreground">Competência</dt>
                                <dd>{{ formatDate(obligation.competence) }}</dd>
                            </div>
                            <div>
                                <dt class="text-muted-foreground">Valor</dt>
                                <dd>
                                    {{
                                        obligation.amount_cents === null
                                            ? 'Desconhecido'
                                            : currency.format(obligation.amount_cents / 100)
                                    }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-muted-foreground">Vencimento</dt>
                                <dd>{{ obligation.due_date ? formatDate(obligation.due_date) : 'Desconhecido' }}</dd>
                            </div>
                        </dl>
                        <div class="mt-3 flex flex-wrap items-center gap-2 text-sm">
                            <label :for="`importance-${obligation.id}`">Importância</label>
                            <select
                                :id="`importance-${obligation.id}`"
                                :value="obligation.importance"
                                :disabled="priorityForm.processing"
                                :aria-label="`Importância de ${obligation.name}`"
                                class="rounded-lg border bg-background px-2 py-1"
                                @change="saveImportance(obligation, $event)"
                            >
                                <option v-for="(label, key) in expenseImportance" :key="key" :value="key">{{ label }}</option>
                            </select>
                            <p v-if="priorityTarget === obligation.commitment_id && priorityForm.errors.importance" role="alert" class="text-destructive">
                                {{ priorityForm.errors.importance }}
                            </p>
                        </div>
                    </li>
                </ul>

                <nav
                    v-if="obligations.prev_page_url || obligations.next_page_url"
                    class="mt-4 flex gap-4 text-sm underline"
                    aria-label="Páginas de despesas"
                >
                    <Link v-if="obligations.prev_page_url" :href="obligations.prev_page_url">Anterior</Link>
                    <Link v-if="obligations.next_page_url" :href="obligations.next_page_url">Próxima</Link>
                </nav>
            </section>
        </div>
    </div>
</template>
