<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FinancialDocument extends Model
{
    public const QUEUED = 'queued';

    public const READY = 'ready';

    public const UNSUPPORTED = 'unsupported';

    public const FAILED = 'failed';

    public const REVIEWED = 'reviewed';

    public const BILL = 'bill';

    public const STATEMENT = 'statement';

    protected $fillable = ['user_id', 'original_name', 'storage_path', 'sha256', 'status'];

    /** @return HasOne<FinancialStatementImport, $this> */
    public function statementImport(): HasOne
    {
        return $this->hasOne(FinancialStatementImport::class);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'extraction' => 'array',
            'review' => 'array',
            'reviewed_at' => 'immutable_datetime',
        ];
    }
}
