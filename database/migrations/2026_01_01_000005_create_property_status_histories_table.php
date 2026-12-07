<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')
                ->constrained('properties')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('previous_status_id')
                ->nullable()
                ->constrained('negotiation_statuses')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('new_status_id')
                ->constrained('negotiation_statuses')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('changed_by')
                ->constrained('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->text('notes')->nullable();
            $table->timestamp('changed_at')->useCurrent();

            $table->index(['property_id', 'changed_at'], 'idx_psh_prop_changed');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_status_histories');
    }
};
