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
    Schema::create('emergency_analyses', function (Blueprint $table) {
        $table->id();
        $table->foreignId('emergency_id')->constrained('emergencies')->onDelete('cascade');
        $table->text('summary')->nullable();
        $table->string('pdf_path')->nullable(); // pour le bouton Générer PDF
        $table->enum('final_decision', ['Urgence résolue', 'Non résolue'])->default('Urgence résolue');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emergency_analyses');
    }
};
