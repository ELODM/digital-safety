<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('projets', function (Blueprint $table) {
            if (!Schema::hasColumn('projets', 'responsible_id')) {
                $table->unsignedBigInteger('responsible_id')->nullable()->after('site_id');
                $table->foreign('responsible_id')->references('id')->on('users')->onDelete('set null');
            }
        });

    }

    public function down(): void {
        Schema::table('projets', function (Blueprint $table) {
            $table->dropForeign(['responsible_id']);
            $table->dropColumn('responsible_id');
        });
    }
};

