export const expenseImportance = {
    unclassified: 'Sem classificação',
    essential: 'Essencial',
    flexible: 'Flexível',
    optional: 'Opcional',
};

export type ExpenseImportance = keyof typeof expenseImportance;
