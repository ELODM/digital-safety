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
    {Schema::table('emergency_interventions', function (Blueprint $table) {
    $table->string('service')->nullable();
    $table->text('remarks')->nullable();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('emergency_interventions', function (Blueprint $table) {
            //
        });
    }
};
