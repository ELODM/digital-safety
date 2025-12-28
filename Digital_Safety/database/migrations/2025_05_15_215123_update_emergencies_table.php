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
    Schema::table('emergencies', function (Blueprint $table) {
        $table->string('type')->nullable();
        $table->string('site')->nullable();
        $table->string('location')->nullable();
        $table->string('reported_by')->nullable();
        $table->enum('severity', ['Mineure', 'Majeure', 'Critique'])->default('Minor');
        $table->dateTime('date_time')->nullable();
        $table->json('preliminary_actions')->nullable(); // liste de checkboxes
        $table->text('attachments')->nullable();
        $table->enum('status', ['Ongoing', 'Resolved'])->default('Ongoing');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
