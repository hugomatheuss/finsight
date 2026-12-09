export type DocumentStatus =
    | 'queued'
    | 'ready'
    | 'unsupported'
    | 'failed'
    | 'reviewed';

export const documentStatus: Record<DocumentStatus, string> = {
    queued: 'Aguardando processamento',
    ready: 'Disponível para revisão',
    unsupported: 'PDF fora da cobertura',
    failed: 'Falha de processamento',
    reviewed: 'Revisado',
};
