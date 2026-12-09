<?php

namespace App\Http\Requests;

use App\Models\FinancialObligation;
use App\Models\User;
use App\Support\BrlAmount;
use Illuminate\Foundation\Http\FormRequest;

class SaveFinancialObligation extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $obligation = $this->route('obligation');

        return $user instanceof User && (
            $obligation === null
            || ($obligation instanceof FinancialObligation && $user->can('update', $obligation))
        );
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'competence' => ['required', 'date_format:Y-m', 'after_or_equal:0001-01'],
            'amount' => ['nullable', 'string', 'regex:'.BrlAmount::PATTERN],
            'due_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:0001-01-01'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.required' => 'Informe o nome do compromisso.',
            'name.max' => 'Use até 120 caracteres no nome.',
            'competence.required' => 'Informe o mês de competência.',
            'competence.date_format' => 'Informe um mês de competência válido.',
            'competence.after_or_equal' => 'Informe um ano a partir de 0001.',
            'amount.regex' => 'Use até 12 dígitos inteiros e duas casas decimais, sem separador de milhar.',
            'due_date.date_format' => 'Informe uma data de vencimento válida.',
            'due_date.after_or_equal' => 'Informe um ano a partir de 0001.',
        ];
    }

    /** @return array{competence: string, amount_cents: ?int, due_date: ?string} */
    public function obligationAttributes(): array
    {
        /** @var array{competence: string, amount?: ?string, due_date?: ?string} $data */
        $data = $this->validated();

        return [
            'competence' => $data['competence'].'-01',
            'amount_cents' => BrlAmount::cents($data['amount'] ?? null),
            'due_date' => $data['due_date'] ?? null,
        ];
    }
}
