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
        Schema::create('trustpilot_action_results', function (Blueprint $table) {
            $table->id();
            $table->string('trustpilot_review_url');
            $table->unsignedBigInteger('trustpilot_action_id');
            $table->string('check_status')->nullable();
            $table->dateTime('checked_at')->nullable();
            $table->timestamps();

            $table->foreign('trustpilot_action_id')->on('trustpilot_actions')->references('id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('trustpilot_action_results');
    }
};
