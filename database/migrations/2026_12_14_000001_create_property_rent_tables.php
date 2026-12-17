<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_rent_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->unique()
                ->constrained('properties')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->string('property_type', 20);
            $table->unsignedSmallInteger('units_count');
            $table->string('rent_mode', 15);
            $table->decimal('rent_factor', 7, 5)->default(0.015);
            $table->timestamps();
        });

        Schema::create('property_rent_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rent_profile_id')
                ->constrained('property_rent_profiles')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->unsignedSmallInteger('unit_number');
            $table->decimal('monthly_rent', 12, 2);
            $table->timestamps();

            $table->unique(['rent_profile_id', 'unit_number'], 'uq_rent_unit_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_rent_units');
        Schema::dropIfExists('property_rent_profiles');
    }
};
