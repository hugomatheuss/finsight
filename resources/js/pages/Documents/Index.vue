<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import type { DocumentStatus } from '@/lib/financial-documents';
import { documentStatus } from '@/lib/financial-documents';

defineProps<{
    documents: {
        data: {
            id: number;
            original_name: string;
            status: DocumentStatus;
            kind: 'bill' | 'statement' | null;
        }[];
        prev_page_url: string | null;
        next_page_url: string | null;
    };
}>();

defineOptions({
    layout: { breadcrumbs: [{ title: 'Documentos', href: '/documentos' }] },
});

const form = useForm<{ document: File | null }>({ document: null });

function selectDocument(event: Event) {
    const input = event.target as HTMLInputElement;
    form.document = input.files?.item(0) ?? null;
}
</script>

<template>
    <Head title="Documentos" />
    <div class="mx-auto w-full max-w-4xl space-y-6 p-4 sm:p-7">
        <header class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-3xl font-semibold tracking-tight">Documentos</h1>
            <Link href="/dashboard" class="text-sm underline">Obrigações</Link>
        </header>

        <form
            class="bg-card text-card-foreground space-y-3 rounded-xl border p-5"
            @submit.prevent="form.post('/documentos')"
        >
            <div>
                <label for="document" class="text-base font-medium"
                    >Importar PDF</label
                >
                <p
                    id="document-limit"
                    class="text-muted-foreground mt-1 text-sm"
                >
                    Boleto ou extrato digital no layout sintético do FinSight,
                    até 2 MB.
                </p>
                <input
                    id="document"
                    type="file"
                    accept="application/pdf,.pdf"
                    required
                    class="mt-3 block max-w-full rounded-md border p-2 text-sm"
                    :aria-invalid="Boolean(form.errors.document)"
                    :aria-describedby="
                        form.errors.document
                            ? 'document-limit document-error'
                            : 'document-limit'
                    "
                    @change="selectDocument"
                />
                <p
                    v-if="form.errors.document"
                    id="document-error"
                    class="text-destructive mt-2 text-sm"
                    role="alert"
                >
                    {{ form.errors.document }}
                </p>
            </div>
            <button
                type="submit"
                :disabled="form.processing || form.document === null"
                class="bg-primary text-primary-foreground rounded-lg px-4 py-2 text-sm font-medium disabled:opacity-60"
            >
                {{ form.processing ? 'Enviando…' : 'Enviar para revisão' }}
            </button>
        </form>

        <p
            v-if="documents.data.length === 0"
            class="text-muted-foreground rounded-xl border p-4 text-sm"
        >
            Nenhum documento nesta página.
        </p>
        <ul v-else class="divide-y rounded-xl border">
            <li
                v-for="document in documents.data"
                :key="document.id"
                class="flex flex-wrap items-center justify-between gap-2 p-4"
            >
                <Link
                    :href="`/documentos/${document.id}`"
                    class="min-w-0 font-medium [overflow-wrap:anywhere] underline"
                    >{{ document.original_name }}</Link
                >
                <span class="text-muted-foreground text-sm">{{
                    documentStatus[document.status]
                }}</span>
            </li>
        </ul>
        <nav
            v-if="documents.prev_page_url || documents.next_page_url"
            class="flex gap-4 text-sm underline"
            aria-label="Páginas de documentos"
        >
            <Link v-if="documents.prev_page_url" :href="documents.prev_page_url"
                >Anterior</Link
            >
            <Link v-if="documents.next_page_url" :href="documents.next_page_url"
                >Próxima</Link
            >
        </nav>
    </div>
</template>
