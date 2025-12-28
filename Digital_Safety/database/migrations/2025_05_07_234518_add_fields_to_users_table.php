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
        Schema::table('users', function (Blueprint $table) {
            $table->string('employee_id')->nullable()->after('name');
            $table->string('job_title')->nullable()->after('employee_id');
            $table->string('password')->nullable()->change(); // pour que ce soit nullable dans le formulaire d’ajout
            $table->string('account_status')->default('Active')->after('password');
            $table->string('department')->nullable()->after('account_status'); // ou unit
            $table->string('status')->default('Active')->after('department');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['employee_id', 'job_title', 'account_status', 'department', 'status']);
        });
    }

};
