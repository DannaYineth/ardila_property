<?php

use App\Support\AddressNormalizer;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->string('address_key', 255)->nullable()->after('address');
        });

        // Calcula la clave de las propiedades que ya existen (incluidas las archivadas).
        DB::table('properties')->select('id', 'address')->orderBy('id')->chunkById(200, function ($rows) {
            foreach ($rows as $row) {
                DB::table('properties')
                    ->where('id', $row->id)
                    ->update(['address_key' => AddressNormalizer::key($row->address)]);
            }
        });

        Schema::table('properties', function (Blueprint $table) {
            $table->dropIndex('idx_prop_del_location');
            $table->dropColumn(['city', 'state', 'zip_code']);
            $table->index('address_key', 'idx_prop_address_key');
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropIndex('idx_prop_address_key');
            $table->dropColumn('address_key');
            $table->string('city', 100)->default('Minneapolis');
            $table->string('state', 50)->default('MN');
            $table->string('zip_code', 20)->nullable();
            $table->index(['deleted_at', 'city', 'state', 'zip_code'], 'idx_prop_del_location');
        });
    }
};
