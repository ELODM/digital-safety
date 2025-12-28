<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // public function up()
    // {
    //     Schema::table('risks', function (Blueprint $table) {
    //         $table->string('type')->nullable();
    //         $table->string('category')->nullable();
    //         $table->string('location')->nullable();
    //         $table->string('raised_by')->nullable();
    //         $table->integer('gravity_index')->default(1);
    //         $table->integer('probability_index')->default(1);
    //         $table->string('criticality')->nullable();
    //         $table->string('attachment')->nullable();
    //     });
    // }
    public function up()
{
    Schema::table('risks', function (Blueprint $table) {
        if (!Schema::hasColumn('risks', 'type')) {
            $table->string('type')->nullable();
        }
        if (!Schema::hasColumn('risks', 'category')) {
            $table->string('category')->nullable();
        }
        if (!Schema::hasColumn('risks', 'location')) {
            $table->string('location')->nullable();
        }
        if (!Schema::hasColumn('risks', 'raised_by')) {
            $table->string('raised_by')->nullable();
        }
        if (!Schema::hasColumn('risks', 'gravity_index')) {
            $table->integer('gravity_index')->default(1);
        }
        if (!Schema::hasColumn('risks', 'probability_index')) {
            $table->integer('probability_index')->default(1);
        }
        if (!Schema::hasColumn('risks', 'criticality')) {
            $table->string('criticality')->nullable();
        }
        if (!Schema::hasColumn('risks', 'attachment')) {
            $table->string('attachment')->nullable();
        }
    });
}

    // public function down()
    // {
    //     Schema::table('risks', function (Blueprint $table) {
    //         $table->dropColumn([
    //             'type',
    //             'category',
    //             'location',
    //             'raised_by',
    //             'gravity_index',
    //             'probability_index',
    //             'criticality',
    //             'attachment',
    //         ]);
    //     });
    // }
    public function down()
{
    Schema::table('risks', function (Blueprint $table) {
        if (Schema::hasColumn('risks', 'type')) {
            $table->dropColumn('type');
        }
        if (Schema::hasColumn('risks', 'category')) {
            $table->dropColumn('category');
        }
        if (Schema::hasColumn('risks', 'location')) {
            $table->dropColumn('location');
        }
        if (Schema::hasColumn('risks', 'raised_by')) {
            $table->dropColumn('raised_by');
        }
        if (Schema::hasColumn('risks', 'gravity_index')) {
            $table->dropColumn('gravity_index');
        }
        if (Schema::hasColumn('risks', 'probability_index')) {
            $table->dropColumn('probability_index');
        }
        if (Schema::hasColumn('risks', 'criticality')) {
            $table->dropColumn('criticality');
        }
        if (Schema::hasColumn('risks', 'attachment')) {
            $table->dropColumn('attachment');
        }
    });
}


};
