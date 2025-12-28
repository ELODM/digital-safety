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
    Schema::table('incidents', function (Blueprint $table) {
        if (!Schema::hasColumn('incidents', 'type_incendie')) {
            $table->string('type_incendie')->nullable();
        }
        if (!Schema::hasColumn('incidents', 'categorie')) {
            $table->string('categorie')->nullable();
        }
        if (!Schema::hasColumn('incidents', 'date_heure')) {
            $table->dateTime('date_heure')->nullable();
        }
        if (!Schema::hasColumn('incidents', 'repondre_par')) {
            $table->string('repondre_par')->nullable();
        }
        if (!Schema::hasColumn('incidents', 'description')) {
            $table->text('description')->nullable();
        }
        if (!Schema::hasColumn('incidents', 'action_prealable')) {
            $table->string('action_prealable')->nullable();
        }
        if (!Schema::hasColumn('incidents', 'criticite')) {
            $table->string('criticite')->nullable();
        }
        if (!Schema::hasColumn('incidents', 'duree')) {
            $table->string('duree')->nullable();
        }
        if (!Schema::hasColumn('incidents', 'severite')) {
            $table->string('severite')->nullable();
        }
    });
}





    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            //
        });
    }
};
