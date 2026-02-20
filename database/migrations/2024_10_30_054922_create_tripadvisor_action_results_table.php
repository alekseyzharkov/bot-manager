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
        Schema::create('tripadvisor_review_check_actions', function (Blueprint $table) {
            $table->id();
            $table->string('tripadvisor_review_url');
            $table->string('check_status')->nullable();
            $table->dateTime('checked_at')->nullable();

            $table->unsignedBigInteger('tripadvisor_account_id');
            $table->foreign('tripadvisor_account_id')->on('tripadvisor_accounts')->references('id');

            $table->unsignedBigInteger('tripadvisor_action_id');
            $table->foreign('tripadvisor_action_id')->on('tripadvisor_actions')->references('id');

            $table->unsignedBigInteger('order_id');
            $table->foreign('order_id')->on('orders')->references('id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tripadvisor_review_check_actions');
    }
};
