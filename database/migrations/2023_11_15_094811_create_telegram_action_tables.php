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
        Schema::create('telegram_channels', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('telegram_channel_id');
            $table->timestamps();
        });

        Schema::create('telegram_actions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->boolean('should_subscribe');
            $table->boolean('should_comment');
            $table->boolean('should_boost');
            $table->json('options');

            $table->morphs('promotable');

            $table->unsignedBigInteger('telegram_account_id');
            $table->foreign('telegram_account_id')->references('id')->on('telegram_accounts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('telegram_actions');
        Schema::dropIfExists('telegram_channels');
    }
};
