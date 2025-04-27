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
        Schema::table('companies', function (Blueprint $table) {
            $table->string('street')->nullable()->after('name');
            $table->string('zipcode')->nullable()->after('street');
            $table->string('city')->nullable()->after('zipcode');
            $table->string('country_code', 2)->nullable()->after('city')->default('DE');
            $table->string('vat_id')->nullable()->after('country_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['street', 'zipcode', 'city', 'country_code', 'vat_id']);
        });
    }
};
