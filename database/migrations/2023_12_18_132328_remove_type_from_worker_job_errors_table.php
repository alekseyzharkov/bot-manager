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
        Schema::table('worker_job_errors', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->timestamp('worker_job_started_at')->after('error_message')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('worker_job_errors', function (Blueprint $table) {
            $table->string('type')->after('id')->nullable();
            $table->dropColumn('worker_job_started_at');
        });
    }
};
