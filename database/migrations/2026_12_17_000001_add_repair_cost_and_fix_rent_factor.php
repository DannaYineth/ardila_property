<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->decimal('repair_cost', 12, 2)->nullable()->after('debt_amount');
        });

        // El factor de renta es una regla fija del sistema: 0.015.
        DB::table('property_rent_profiles')->update(['rent_factor' => 0.015]);
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn('repair_cost');
        });
    }
};
