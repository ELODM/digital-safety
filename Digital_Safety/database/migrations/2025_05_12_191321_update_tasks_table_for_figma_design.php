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
    Schema::table('tasks', function (Blueprint $table) {
        if (!Schema::hasColumn('tasks', 'title')) {
            $table->string('title')->nullable();
        }
        if (!Schema::hasColumn('tasks', 'description')) {
            $table->text('description')->nullable();
        }
        if (!Schema::hasColumn('tasks', 'site_id')) {
            $table->unsignedBigInteger('site_id')->nullable();
        }
        if (!Schema::hasColumn('tasks', 'project_id')) {
            $table->unsignedBigInteger('project_id')->nullable();
        }
        if (!Schema::hasColumn('tasks', 'user_id')) {
            $table->unsignedBigInteger('user_id')->nullable();
        }
        if (!Schema::hasColumn('tasks', 'start_date')) {
            $table->date('start_date')->nullable();
        }
        if (!Schema::hasColumn('tasks', 'due_date')) {
            $table->date('due_date')->nullable();
        }
        if (!Schema::hasColumn('tasks', 'status')) {
            $table->enum('status', ['To do', 'In Progress', 'Completed'])->default('To do');
        }
        if (!Schema::hasColumn('tasks', 'attachment')) {
            $table->string('attachment')->nullable();
        }
        if (!Schema::hasColumn('tasks', 'observations')) {
            $table->text('observations')->nullable();
        }
    });
}



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['site_id']);
            $table->dropForeign(['project_id']);
            $table->dropForeign(['user_id']);

            $table->dropColumn([
                'title',
                'description',
                'site_id',
                'project_id',
                'user_id',
                'start_date',
                'due_date',
                'status',
                'attachment',
                'observations'
            ]);
        });
    }

};
