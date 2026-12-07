<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_extractions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')
                ->nullable()
                ->constrained('properties')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->string('provider', 60);
            $table->string('model', 100);
            $table->boolean('is_simulated')->default(false);
            $table->longText('source_description');
            $table->json('extracted_payload')->nullable();
            $table->json('confirmed_payload')->nullable();
            $table->enum('status', ['pending_review', 'confirmed', 'discarded', 'failed'])->default('pending_review');
            $table->text('error_message')->nullable();
            $table->unsignedInteger('latency_ms')->nullable();

            $table->foreignId('confirmed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();

            $table->index(['property_id', 'status', 'created_at'], 'idx_ai_prop_status');
            $table->index(['user_id', 'created_at'], 'idx_ai_user_created');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_extractions');
    }
};
