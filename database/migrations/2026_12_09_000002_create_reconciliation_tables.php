<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 120);
            $table->timestamps();
            $table->unique(['user_id', 'name']);
        });

        Schema::create('financial_statement_imports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('financial_document_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('financial_account_id')->index()->constrained()->cascadeOnDelete();
            $table->date('coverage_start')->nullable();
            $table->date('coverage_end')->nullable();
            $table->jsonb('unresolved_rows');
            $table->timestamps();
        });

        Schema::create('financial_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('financial_account_id')->constrained()->cascadeOnDelete();
            $table->string('status', 10);
            $table->string('reference', 120);
            $table->date('date');
            $table->bigInteger('amount_cents');
            $table->text('description');
            $table->timestamps();
            $table->unique(['financial_account_id', 'status', 'reference'], 'financial_transactions_source_identity');
            $table->index(['financial_account_id', 'date']);
        });

        Schema::create('financial_transaction_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('financial_document_id')->constrained()->cascadeOnDelete();
            $table->foreignId('financial_transaction_id')->index()->constrained()->cascadeOnDelete();
            $table->unsignedInteger('page');
            $table->unsignedInteger('line');
            $table->unique(['financial_document_id', 'page', 'line'], 'financial_transaction_sources_position');
        });

        Schema::create('financial_reconciliations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('financial_obligation_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('financial_transaction_id')->unique()->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_reconciliations');
        Schema::dropIfExists('financial_transaction_sources');
        Schema::dropIfExists('financial_transactions');
        Schema::dropIfExists('financial_statement_imports');
        Schema::dropIfExists('financial_accounts');
    }
};
