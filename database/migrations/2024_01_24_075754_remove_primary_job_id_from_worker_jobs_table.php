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
            $table->dropColumn('primary_worker_job_id');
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
            $table->unsignedBigInteger('primary_worker_job_id')->nullable()->after('id');
        });
    }
};
