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
        Schema::create('yappy_accounts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('status')->default('new');
            $table->unsignedBigInteger('browser_profile_id');
            $table->timestamp('registered_at')->nullable();
            $table->timestamps();

            $table->foreign('browser_profile_id')->references('id')->on('browser_profiles');
        });

        Schema::create('yappy_account_registration_actions', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('yappy_account_id');
            $table->foreign('yappy_account_id')->references('id')->on('yappy_accounts');
        });

        Schema::create('yappy_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('yappy_profile_id');
            $table->unsignedBigInteger('remains_subscribers')->default(0);
            $table->timestamps();
        });

        Schema::create('yappy_videos', function (Blueprint $table) {
            $table->id();
            $table->string('yappy_video_id');
            $table->unsignedBigInteger('remains_views')->default(0);
            $table->unsignedBigInteger('remains_likes')->default(0);
            $table->timestamps();
        });

        Schema::create('yappy_actions', function (Blueprint $table) {
            $table->id();
            $table->boolean('should_like');
            $table->boolean('should_subscribe');

            $table->morphs('promotable');

            $table->unsignedBigInteger('yappy_account_id');
            $table->foreign('yappy_account_id')->references('id')->on('yappy_accounts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('yappy_actions');
        Schema::dropIfExists('yappy_videos');
        Schema::dropIfExists('yappy_profiles');
        Schema::dropIfExists('yappy_account_registration_actions');
        Schema::dropIfExists('yappy_accounts');
    }
};
