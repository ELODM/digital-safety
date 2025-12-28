<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('interventions', function (Blueprint $table) {
        $table->id();
        $table->string('type')->nullable();
        $table->string('action')->nullable();
        $table->string('equipe')->nullable();
        $table->foreignId('incident_id')->nullable()->constrained(); // si tu veux relier à un incident
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interventions');
    }
};
