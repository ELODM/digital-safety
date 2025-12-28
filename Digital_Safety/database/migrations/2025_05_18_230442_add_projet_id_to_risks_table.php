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
    Schema::table('risks', function (Blueprint $table) {
        $table->unsignedBigInteger('projet_id')->nullable()->after('location');
    });
}

public function down()
{
    Schema::table('risks', function (Blueprint $table) {
        $table->dropColumn('projet_id');
    });
}

};
