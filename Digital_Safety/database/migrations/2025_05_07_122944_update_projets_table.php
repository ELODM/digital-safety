<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projets', function (Blueprint $table) {
            if (!Schema::hasColumn('projets', 'title')) {
                $table->string('title')->after('id');
            }

            if (!Schema::hasColumn('projets', 'start_date')) {
                $table->date('start_date')->nullable()->after('title');
            }

            if (!Schema::hasColumn('projets', 'description')) {
                $table->text('description')->nullable()->after('start_date');
            }

            if (!Schema::hasColumn('projets', 'status')) {
                $table->string('status')->default('Planned')->after('description');
            }

            if (!Schema::hasColumn('projets', 'site_id')) {
                $table->unsignedBigInteger('site_id')->nullable()->after('status');
                $table->foreign('site_id')->references('id')->on('sites')->onDelete('set null');
            }

            // AJOUT à faire pour la maquette Figma
            if (!Schema::hasColumn('projets', 'person_id')) {
                $table->unsignedBigInteger('person_id')->nullable()->after('site_id');
                $table->foreign('person_id')->references('id')->on('users')->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('projets', function (Blueprint $table) {
            if (Schema::hasColumn('projets', 'person_id')) {
                $table->dropForeign(['person_id']);
                $table->dropColumn('person_id');
            }
        });
    }
};
