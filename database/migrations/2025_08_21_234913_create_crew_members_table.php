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
        Schema::create('crew_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('first_name');
            $table->string('last_name');
            $table->enum('role', ['captain', 'first_officer', 'flight_attendant']);
            $table->enum('experience_level', ['junior', 'senior', 'veteran']);
            $table->decimal('base_salary_monthly', 10, 2);
            $table->decimal('flight_hour_rate', 8, 2);
            $table->foreignId('base_airport_id')->constrained('airports')->onDelete('cascade');
            $table->enum('status', ['active', 'on_leave', 'terminated'])->default('active');
            $table->date('hire_date');
            $table->date('contract_end_date')->nullable();
            $table->timestamps();
            
            $table->index(['company_id', 'role', 'status']);
            $table->index(['base_airport_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crew_members');
    }
};
