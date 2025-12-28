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
    Schema::create('emergency_interventions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('emergency_id')->constrained('emergencies')->onDelete('cascade');
        $table->string('technician');
        $table->string('role');
        $table->string('task');
        $table->enum('status', ['En attente', 'En cours', 'Terminé'])->default('En attente');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emergency_interventions');
    }
};
