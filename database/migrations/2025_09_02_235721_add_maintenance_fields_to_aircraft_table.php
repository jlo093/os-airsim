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
            $table->decimal('total_flight_hours', 8, 2)->default(0)->after('status');
            $table->timestamp('last_a_check')->nullable()->after('total_flight_hours');
            $table->timestamp('last_b_check')->nullable()->after('last_a_check');
            $table->timestamp('last_c_check')->nullable()->after('last_b_check');
            $table->timestamp('last_d_check')->nullable()->after('last_c_check');
            $table->boolean('needs_maintenance')->default(false)->after('last_d_check');
            $table->timestamp('maintenance_due_date')->nullable()->after('needs_maintenance');
            $table->text('maintenance_notes')->nullable()->after('maintenance_due_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('aircraft', function (Blueprint $table) {
            $table->dropColumn([
                'total_flight_hours',
                'last_a_check',
                'last_b_check',
                'last_c_check',
                'last_d_check',
                'needs_maintenance',
                'maintenance_due_date',
                'maintenance_notes',
            ]);
        });
    }
};
