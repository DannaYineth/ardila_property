<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('negotiation_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);
            $table->string('slug', 80)->unique();
            $table->string('color', 20)->default('#64748B');
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->boolean('is_terminal')->default(false);
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['sort_order', 'is_terminal'], 'idx_neg_statuses_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('negotiation_statuses');
    }
};
