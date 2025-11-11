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
        Schema::table('countries', function (Blueprint $table) {
            $table->string('registration_prefix', 10)->nullable()->after('iso3_code');
            $table->string('registration_format', 50)->nullable()->after('registration_prefix');
            $table->integer('next_registration_number')->default(1)->after('registration_format');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('countries', function (Blueprint $table) {
            $table->dropColumn(['registration_prefix', 'registration_format', 'next_registration_number']);
        });
    }
};

