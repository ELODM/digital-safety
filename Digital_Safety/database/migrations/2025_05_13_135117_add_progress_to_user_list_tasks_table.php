<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up()
    {
        if (!Schema::hasColumn('user_list_tasks', 'progress')) {
            Schema::table('user_list_tasks', function (Blueprint $table) {
                $table->unsignedTinyInteger('progress')->default(0)->after('task_id');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('user_list_tasks', 'progress')) {
            Schema::table('user_list_tasks', function (Blueprint $table) {
                $table->dropColumn('progress');
            });
        }
    }
};
