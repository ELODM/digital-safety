<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // Dans le fichier de migration
public function up()
{
    Schema::table('sites', function (Blueprint $table) {
        $table->string('type')->after('description'); // Production/Stockage/etc
        $table->string('status')->default('actif'); // Actif/Inactif
        $table->foreignId('responsible_id')->constrained('users');
        $table->string('location'); // Zone Ouest/etc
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
