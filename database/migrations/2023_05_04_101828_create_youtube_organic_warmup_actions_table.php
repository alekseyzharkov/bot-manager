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
        Schema::create('youtube_organic_warmup_actions', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->smallInteger('sort_id');

            $table->unsignedBigInteger('google_account_id');
            $table->foreign('google_account_id')->references('id')->on('google_accounts');
        });

        Schema::create('youtube_channel_youtube_organic_warmup_action', function (Blueprint $table) {
            $table->unsignedBigInteger('youtube_channel_id');
            $table->foreign('youtube_channel_id', 'youtube_organic_channel_foreign')
                ->references('id')
                ->on('youtube_channels');

            $table->unsignedBigInteger('youtube_organic_warmup_action_id');
            $table->foreign('youtube_organic_warmup_action_id', 'youtube_organic_action_foreign')
                ->references('id')
                ->on('youtube_organic_warmup_actions');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('youtube_channel_youtube_organic_warmup_action');
        Schema::dropIfExists('youtube_organic_warmup_actions');
    }
};
