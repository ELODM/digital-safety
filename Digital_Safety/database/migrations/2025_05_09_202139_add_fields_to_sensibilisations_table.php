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
        Schema::table('sensibilisations', function (Blueprint $table) {
            $table->string('categorie')->nullable();
            $table->string('roles_cibles')->nullable(); // stocker en JSON ou string (ex: "Opérateur,Responsable")
            $table->string('type_contenu')->nullable(); // 'Vidéo' ou 'Document'
            $table->string('fichier')->nullable(); // chemin du fichier
            $table->string('norme_iso')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sensibilisations', function (Blueprint $table) {
            //
        });
    }
};
