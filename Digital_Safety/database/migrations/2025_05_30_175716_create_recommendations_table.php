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
        Schema::create('recommendations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('analysis_id')->constrained()->onDelete('cascade');
    $table->foreignId('proposed_by')->constrained('users');
    $table->foreignId('assigned_to')->nullable()->constrained('users');
    $table->text('description');
    $table->enum('priority', ['Basse', 'Moyenne', 'Élevée'])->default('Moyenne');
    $table->enum('status', ['Non traitée', 'En cours', 'Appliquée'])->default('Non traitée');
    $table->date('due_date')->nullable();
    $table->string('file')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recommendations');
    }
};
