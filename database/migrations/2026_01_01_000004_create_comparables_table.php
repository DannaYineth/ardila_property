<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comparables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')
                ->constrained('properties')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->string('address', 255);
            $table->string('city', 100)->default('Minneapolis');
            $table->string('state', 50)->default('MN');
            $table->string('zip_code', 20)->nullable();

            $table->decimal('sale_price', 12, 2);
            $table->decimal('area_value', 10, 2)->nullable();
            $table->enum('area_unit', ['sqft', 'sqm'])->default('sqft');
            $table->decimal('area_sqm', 10, 2)->nullable();
            $table->unsignedTinyInteger('bedrooms')->nullable();
            $table->decimal('bathrooms', 4, 1)->nullable();
            $table->string('garage', 120)->nullable();
            $table->string('property_condition', 120)->nullable();
            $table->decimal('distance_miles', 5, 2)->nullable();
            $table->date('sale_date')->nullable();
            $table->string('source_url', 500)->nullable();
            $table->text('notes')->nullable();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->softDeletes();
            $table->timestamps();

            $table->index(['property_id', 'deleted_at', 'sale_date'], 'idx_comp_prop_del_date');
            $table->index(['property_id', 'deleted_at', 'sale_price'], 'idx_comp_prop_del_price');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comparables');
    }
};
