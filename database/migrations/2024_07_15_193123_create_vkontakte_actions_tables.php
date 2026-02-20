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
        Schema::create('vkontakte_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('vkontakte_profile_name');
            $table->timestamps();
        });

        Schema::create('vkontakte_posts', function (Blueprint $table) {
            $table->id();
            $table->string('vkontakte_post_id');
            $table->timestamps();

            $table->unsignedBigInteger('vkontakte_profile_id');
            $table->foreign('vkontakte_profile_id')->references('id')->on('vkontakte_profiles');
        });

        Schema::create('vkontakte_actions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->boolean('should_subscribe_profile');
            $table->boolean('should_subscribe_group');
            $table->boolean('should_like');
            $table->boolean('should_repost');
            $table->boolean('should_comment');
            $table->unsignedBigInteger('comment_id')->nullable();
            $table->string('comment_type')->nullable();

            $table->morphs('promotable');

            $table->unsignedBigInteger('vkontakte_account_id');
            $table->foreign('vkontakte_account_id')->references('id')->on('vkontakte_accounts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vkontakte_actions');
        Schema::dropIfExists('vkontakte_posts');
        Schema::dropIfExists('vkontakte_profiles');
    }
};
