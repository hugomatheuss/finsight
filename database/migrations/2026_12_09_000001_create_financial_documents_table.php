<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('financial_obligation_id')->nullable()->index()->constrained()->nullOnDelete();
            $table->string('original_name');
            $table->string('storage_path')->unique();
            $table->char('sha256', 64);
            $table->string('status', 16);
            $table->string('kind', 16)->nullable();
            $table->jsonb('extraction')->nullable();
            $table->jsonb('review')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'sha256']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_documents');
    }
};
