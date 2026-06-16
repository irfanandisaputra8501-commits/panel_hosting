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
            $table->decimal('price', 12, 2)->nullable()->change();
            $table->integer('duration')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hosting_packages', function (Blueprint $table) {
            $table->decimal('price', 12, 2)->nullable(false)->change();
            $table->integer('duration')->nullable(false)->change();
        });
    }
};
