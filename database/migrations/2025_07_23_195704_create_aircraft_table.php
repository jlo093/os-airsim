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
        Schema::create('aircraft', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('base_type_id')->constrained('aircraft_base_types')->onDelete('cascade');
            $table->string('registration')->unique();
            $table->decimal('purchase_price', 15, 2);
            $table->foreignId('current_airport_id')->constrained('airports');
            $table->enum('status', ['on_ground', 'taxiing', 'in_air'])->default('on_ground');
            $table->boolean('for_sale')->default(false);
            $table->decimal('sale_price', 15, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aircraft');
    }
};
