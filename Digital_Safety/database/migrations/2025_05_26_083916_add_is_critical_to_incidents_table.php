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
        $table->boolean('is_critical')->default(false)->after('status');
    });
}

public function down()
{
    Schema::table('incidents', function (Blueprint $table) {
        $table->dropColumn('is_critical');
    });
}

};
