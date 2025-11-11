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
        Schema::table('aircraft', function (Blueprint $table) {
            $table->enum('ownership_type', ['purchased', 'leased'])->default('purchased')->after('purchase_price');
            $table->decimal('weekly_lease_rate', 10, 2)->nullable()->after('ownership_type');
            $table->date('lease_start_date')->nullable()->after('weekly_lease_rate');
            $table->date('lease_end_date')->nullable()->after('lease_start_date');
            $table->date('next_payment_due')->nullable()->after('lease_end_date');
            $table->integer('lease_term_weeks')->nullable()->after('next_payment_due');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('aircraft', function (Blueprint $table) {
            $table->dropColumn([
                'ownership_type',
                'weekly_lease_rate',
                'lease_start_date',
                'lease_end_date',
                'next_payment_due',
                'lease_term_weeks'
            ]);
        });
    }
};
