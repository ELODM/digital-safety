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

        // Clés étrangères
        $table->foreignId('emergency_id')->constrained()->onDelete('cascade');
        $table->foreignId('project_id')->nullable()->constrained('projets')->onDelete('set null');
        $table->foreignId('task_id')->nullable()->constrained('tasks')->onDelete('set null');
        $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');

        // Champs de données
        $table->timestamp('started_at')->nullable();
        $table->timestamp('ended_at')->nullable();
        $table->text('description')->nullable();
        $table->text('observations')->nullable();
        $table->string('file')->nullable();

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
