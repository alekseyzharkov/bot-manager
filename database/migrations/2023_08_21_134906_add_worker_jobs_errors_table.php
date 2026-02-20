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
        Schema::create('worker_job_errors', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('worker_job_id');
            $table->string('type');
            $table->text('error_message');
            $table->timestamp('created_at');

            $table->foreign('worker_job_id')->references('id')->on('worker_jobs');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('worker_job_errors');
    }
};
