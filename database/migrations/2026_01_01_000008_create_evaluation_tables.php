<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluation_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->text('description')->nullable();
            $table->foreignId('evaluator_id')
                ->constrained('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->enum('status', ['draft', 'in_progress', 'completed'])->default('draft');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'evaluator_id', 'created_at'], 'idx_eval_sessions_status');
        });

        Schema::create('evaluation_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_session_id')
                ->constrained('evaluation_sessions')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('property_id')
                ->nullable()
                ->constrained('properties')
                ->nullOnDelete()
                ->cascadeOnUpdate();
            $table->string('reference_case_code', 40);
            $table->enum('method', ['manual', 'ai_assisted']);
            $table->unsignedInteger('duration_seconds');
            $table->unsignedTinyInteger('fields_evaluated')->default(6);
            $table->unsignedTinyInteger('fields_correct');
            $table->unsignedTinyInteger('fields_incorrect');
            $table->unsignedTinyInteger('fields_omitted');
            $table->unsignedTinyInteger('analyst_corrections')->default(0);
            $table->unsignedTinyInteger('total_errors');
            $table->json('reference_data');
            $table->json('recorded_data');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['evaluation_session_id', 'reference_case_code', 'method'], 'uk_eval_session_case_method');
            $table->index(['evaluation_session_id', 'method'], 'idx_eval_results_session_method');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluation_results');
        Schema::dropIfExists('evaluation_sessions');
    }
};
