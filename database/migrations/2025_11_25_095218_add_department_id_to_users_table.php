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
        if (! Schema::hasColumn('users', 'department_id')) {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('department_id')->nullable()->after('institution_id');
        });

        // Add foreign key in a separate schema call to avoid issues on some MySQL versions
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('set null');
        });
    }
}

    /**
     * Reverse the migrations.
     */
    public function down()
    {
       if (Schema::hasColumn('users', 'department_id')) {
        Schema::table('users', function (Blueprint $table) {
            // Drop foreign key if exists - Laravel throws if not present, so guard with try/catch
            try {
                $table->dropForeign(['department_id']);
            } catch (\Exception $e) {
                // ignore if FK not present
            }
            $table->dropColumn('department_id');
        });
    }
    }
};
