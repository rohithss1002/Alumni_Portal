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
        Schema::table('users', function (Blueprint $table) {
        $table->unsignedBigInteger('institution_id')->nullable()->index();
        $table->unsignedBigInteger('department_id')->nullable()->index();
        $table->string('role')->default('alumnus');
        $table->string('status')->default('pending');

        $table->foreign('institution_id')->references('id')->on('institutions')->onDelete('cascade');
        $table->foreign('department_id')->references('id')->on('departments')->onDelete('set null');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
