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
        Schema::create('twitter_accounts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('status')->default('new');
            $table->unsignedBigInteger('browser_profile_id');

            $table->timestamp('registered_at')->nullable();
            $table->timestamps();

            $table->foreign('browser_profile_id')->references('id')->on('browser_profiles');
        });

        Schema::create('twitter_account_registration_actions', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('twitter_account_id');
            $table->foreign('twitter_account_id', 'twitter_accounts_foreign')
                ->references('id')
                ->on('twitter_accounts');
        });

        Schema::create('twitter_channels', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('twitter_channel_id');
            $table->timestamps();
        });

        Schema::create('twitter_tweets', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('twitter_tweet_id');

            $table->unsignedBigInteger('twitter_channel_id');
            $table->foreign('twitter_channel_id')->references('id')->on('twitter_channels');

            $table->timestamps();
        });

        Schema::create('twitter_actions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->boolean('should_follow');
            $table->boolean('should_retweet');
            $table->boolean('should_like');

            $table->morphs('promotable');

            $table->unsignedBigInteger('twitter_account_id');
            $table->foreign('twitter_account_id')->references('id')->on('twitter_accounts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('twitter_actions');
        Schema::dropIfExists('twitter_tweets');
        Schema::dropIfExists('twitter_channels');
        Schema::dropIfExists('twitter_account_registration_actions');
        Schema::dropIfExists('twitter_accounts');
    }
};
