<?php

namespace App\Http\Requests;

use App\Models\FinancialDocument;
use App\Models\User;
use App\Support\BrlAmount;
use Illuminate\Foundation\Http\FormRequest;

class ReviewFinancialDocument extends FormRequest
{
    public function authorize(): bool
    {
        $document = $this->route('document');
        $user = $this->user();

        if (! $document instanceof FinancialDocument || ! $user instanceof User || ! $user->can('view', $document)) {
            return false;
        }

        abort_unless(in_array($document->status, [FinancialDocument::READY, FinancialDocument::REVIEWED], true), 409);

        return true;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        $document = $this->route('document');
        if (! $document instanceof FinancialDocument || $document->kind !== FinancialDocument::BILL || $document->status !== FinancialDocument::READY) {
            return [];
        }

        return [
            'obligation_id' => ['required', 'integer', 'min:1'],
            'competence' => ['required', 'date_format:Y-m', 'after_or_equal:0001-01'],
            'due_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:0001-01-01'],
            'amount' => ['required', 'string', 'regex:'.BrlAmount::PATTERN],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'obligation_id.required' => 'Selecione uma obrigação.',
            'competence.required' => 'Informe o mês de competência.',
            'competence.date_format' => 'Informe um mês de competência válido.',
            'due_date.required' => 'Informe o vencimento.',
            'due_date.date_format' => 'Informe uma data de vencimento válida.',
            'amount.required' => 'Informe o valor individual.',
            'amount.regex' => 'Use até 12 dígitos inteiros e duas casas decimais, sem separador de milhar.',
        ];
    }
}
