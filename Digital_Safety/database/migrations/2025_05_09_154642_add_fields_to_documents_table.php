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
{Schema::table('documents', function (Blueprint $table) {
    if (!Schema::hasColumn('documents', 'categorie')) {
        $table->string('categorie')->nullable();
    }
    if (!Schema::hasColumn('documents', 'site_id')) {
        $table->unsignedBigInteger('site_id')->nullable();
    }
    if (!Schema::hasColumn('documents', 'description')) {
        $table->text('description')->nullable();
    }
    if (!Schema::hasColumn('documents', 'date_emission')) {
        $table->date('date_emission')->nullable();
    }
    if (!Schema::hasColumn('documents', 'version')) {
        $table->string('version')->nullable();
    }
    if (!Schema::hasColumn('documents', 'statut')) {
        $table->enum('statut', ['Actif', 'Expiré'])->default('Actif');
    }
    if (!Schema::hasColumn('documents', 'auteur')) {
        $table->string('auteur')->nullable();
    }
});


}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            //
        });
    }
};
