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
        Schema::create('twitter_channel_followers_check_actions', function (Blueprint $table) {
            $table->id();
            $table->morphs('promotable', 'twitter_followers_check_promotable_type_promotable_index');

            $table->unsignedBigInteger('twitter_account_id');
            $table->foreign('twitter_account_id', 'twitter_followers_check_promotable')
                ->references('id')->on('twitter_accounts');
        });

        Schema::create('twitter_tweet_retweets_check_actions', function (Blueprint $table) {
            $table->id();
            $table->morphs('promotable', 'twitter_retweets_check_promotable_type_promotable_index');

            $table->unsignedBigInteger('twitter_account_id');
            $table->foreign('twitter_account_id', 'twitter_retweets_check_promotable')
                ->references('id')->on('twitter_accounts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('twitter_tweet_retweets_check_actions');
        Schema::dropIfExists('twitter_channel_followers_check_actions');
    }
};
