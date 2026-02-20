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
        Schema::create('worker_jobs', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedSmallInteger('priority');
            $table->index('priority');

            $table->morphs('action');

            $table->enum('status', [
                'new',
                'in_processing',
                'completed',
                'timeout',
                'canceled',
            ]);

            $table->timestamp('planned_at');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();

            $table->unsignedSmallInteger('worker_id')->nullable();
            $table->foreign('worker_id')->references('id')->on('workers');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('worker_jobs');
    }
};
