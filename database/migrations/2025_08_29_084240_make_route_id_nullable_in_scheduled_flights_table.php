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
        Schema::table('scheduled_flights', function (Blueprint $table) {
            // Drop the existing foreign key constraint
            $table->dropForeign(['route_id']);
            
            // Make route_id nullable and re-add the foreign key
            $table->foreignId('route_id')->nullable()->change();
            $table->foreign('route_id')->references('id')->on('routes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('scheduled_flights', function (Blueprint $table) {
            // Drop the foreign key constraint
            $table->dropForeign(['route_id']);
            
            // Make route_id not nullable again and re-add the foreign key
            $table->foreignId('route_id')->nullable(false)->change();
            $table->foreign('route_id')->references('id')->on('routes')->onDelete('cascade');
        });
    }
};
