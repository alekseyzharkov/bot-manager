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
        Schema::create('rutube_accounts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('status');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('password');
            $table->date('date_of_birth');
            $table->unsignedBigInteger('warmup_count')->nullable();

            $table->unsignedBigInteger('nickname_id');
            $table->unsignedBigInteger('email_id');
            $table->unsignedBigInteger('browser_profile_id');

            $table->timestamps();

            $table->foreign('nickname_id')->references('id')->on('nicknames');
            $table->foreign('email_id')->references('id')->on('emails');
            $table->foreign('browser_profile_id')->references('id')->on('browser_profiles');
        });

        Schema::create('rutube_account_registration_actions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('rutube_account_id');
            $table->foreign('rutube_account_id', 'rutube_accounts_foreign')
                ->references('id')
                ->on('rutube_accounts');
        });

        Schema::create('rutube_videos', function (Blueprint $table) {
            $table->id();
            $table->string('rutube_video_id');
            $table->timestamps();
        });

        Schema::create('rutube_channels', function (Blueprint $table) {
            $table->id();
            $table->string('rutube_channel_id');
            $table->timestamps();
        });

        Schema::create('rutube_actions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->boolean('should_like');
            $table->boolean('should_top');
            $table->boolean('should_subscribe');
            $table->boolean('should_comment');
            $table->unsignedBigInteger('comment_id')->nullable();
            $table->string('comment_type')->nullable();

            $table->morphs('promotable');

            $table->unsignedBigInteger('rutube_account_id');
            $table->foreign('rutube_account_id')->references('id')->on('rutube_accounts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rutube_actions');
        Schema::dropIfExists('rutube_channels');
        Schema::dropIfExists('rutube_videos');
        Schema::dropIfExists('rutube_account_registration_actions');
        Schema::dropIfExists('rutube_accounts');
    }
};
