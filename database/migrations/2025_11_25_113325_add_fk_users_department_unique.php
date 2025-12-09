<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'department_id')) {
            Schema::table('users', function (Blueprint $table) {
                // Using UNIQUE FK name to avoid MySQL duplicate name error
                try {
                    $table->foreign('department_id', 'fk_users_department_001')
                          ->references('id')->on('departments')
                          ->onDelete('set null');
                } catch (\Throwable $e) {
                    // Ignore if already exists
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'department_id')) {
            Schema::table('users', function (Blueprint $table) {
                try {
                    $table->dropForeign('fk_users_department_001');
                } catch (\Throwable $e) {
                    // Ignore
                }
            });
        }
    }
};

