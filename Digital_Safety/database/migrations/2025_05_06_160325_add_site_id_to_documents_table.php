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
    Schema::table('documents', function (Blueprint $table) {
        $table->unsignedBigInteger('site_id')->nullable()->after('id');

        // Si tu veux ajouter une contrainte de clé étrangère :
        $table->foreign('site_id')->references('id')->on('sites')->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('documents', function (Blueprint $table) {
        $table->dropForeign(['site_id']);
        $table->dropColumn('site_id');
    });
}

};
