<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('hosting_packages', function (Blueprint $table) {
            $table->decimal('price_monthly', 12, 2)->nullable()->after('price');
            $table->decimal('price_yearly', 12, 2)->nullable()->after('price_monthly');
            $table->string('storage_unit', 10)->default('GB')->after('storage');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hosting_packages', function (Blueprint $table) {
            $table->dropColumn(['price_monthly', 'price_yearly', 'storage_unit']);
        });
    }
};
