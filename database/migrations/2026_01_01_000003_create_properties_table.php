<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('address', 255);
            $table->string('city', 100)->default('Minneapolis');
            $table->string('state', 50)->default('MN');
            $table->string('zip_code', 20)->nullable();

            // Monetary fields strictly in USD using DECIMAL(12,2)
            $table->decimal('listing_price', 12, 2);
            $table->decimal('offer_price', 12, 2)->nullable();
            $table->decimal('arv', 12, 2)->nullable();
            $table->decimal('annual_taxes', 12, 2)->nullable();
            $table->decimal('debt_amount', 12, 2)->nullable();

            // Physical attributes (supports US sqft + normalized m2)
            $table->decimal('area_value', 10, 2)->nullable();
            $table->enum('area_unit', ['sqft', 'sqm'])->default('sqft');
            $table->decimal('area_sqm', 10, 2)->nullable();
            $table->unsignedTinyInteger('bedrooms')->nullable();
            $table->decimal('bathrooms', 4, 1)->nullable();
            $table->string('garage', 120)->nullable();
            $table->string('property_condition', 120)->nullable();

            $table->longText('original_description')->nullable();
            $table->string('listing_url', 500)->nullable();

            $table->foreignId('negotiation_status_id')
                ->constrained('negotiation_statuses')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->text('analyst_notes')->nullable();

            $table->foreignId('assigned_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            // Optimistic concurrency control
            $table->unsignedInteger('version')->default(1);
            $table->softDeletes();
            $table->timestamps();

            $table->index(['deleted_at', 'negotiation_status_id', 'created_at'], 'idx_prop_del_status_created');
            $table->index(['deleted_at', 'assigned_user_id', 'negotiation_status_id'], 'idx_prop_del_assigned');
            $table->index(['deleted_at', 'listing_price'], 'idx_prop_del_price');
            $table->index(['deleted_at', 'city', 'state', 'zip_code'], 'idx_prop_del_location');
            $table->index(['deleted_at', 'bedrooms', 'bathrooms'], 'idx_prop_del_specs');
            $table->index('address', 'idx_prop_address');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
