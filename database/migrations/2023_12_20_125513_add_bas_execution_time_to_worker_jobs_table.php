<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('worker_jobs', function (Blueprint $table) {
            $table->unsignedInteger('bas_execution_time_seconds')->after('status')->nullable();
        });

        Schema::table('worker_job_errors', function (Blueprint $table) {
            $table->unsignedInteger('bas_execution_time_seconds')->after('error_message')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('worker_jobs', function (Blueprint $table) {
            $table->dropColumn('bas_exec_time_seconds');
        });

        Schema::table('worker_job_errors', function (Blueprint $table) {
            $table->dropColumn('bas_exec_time_seconds');
        });
    }
};
