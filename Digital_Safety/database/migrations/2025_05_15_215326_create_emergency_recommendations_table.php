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
    Schema::create('emergency_recommendations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('emergency_id')->constrained('emergencies')->onDelete('cascade');
        $table->string('action');
        $table->string('procedure_link')->nullable();
        $table->enum('status', ['Pending', 'Validated'])->default('Pending');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emergency_recommendations');
    }
};
