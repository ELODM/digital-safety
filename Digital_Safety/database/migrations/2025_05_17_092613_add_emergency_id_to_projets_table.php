<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Schema::table('projets', function (Blueprint $table) {
        //     $table->unsignedBigInteger('emergency_id')->nullable()->after('site_id');
        //     $table->foreign('emergency_id')->references('id')->on('emergencies')->onDelete('set null');
        // });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projets', function (Blueprint $table) {
            //
        });
    }
};
