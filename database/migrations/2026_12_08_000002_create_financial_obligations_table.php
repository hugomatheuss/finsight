<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_obligations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('financial_commitment_id')->index()->constrained()->cascadeOnDelete();
            $table->date('competence');
            $table->bigInteger('amount_cents')->nullable();
            $table->date('due_date')->nullable();
            $table->timestamps();
        });

        DB::statement('ALTER TABLE financial_obligations ADD CONSTRAINT financial_obligations_nonnegative_amount CHECK (amount_cents >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_obligations');
    }
};
