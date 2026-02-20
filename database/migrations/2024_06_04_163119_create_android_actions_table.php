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
        Schema::create('android_accounts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('status');
            $table->unsignedBigInteger('android_instance_id')->nullable();
            $table->unsignedBigInteger('browser_profile_id');

            $table->timestamps();

            $table->foreign('browser_profile_id')->references('id')->on('browser_profiles');
        });

        Schema::create('android_account_authentication_actions', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('android_account_id');
            $table->foreign('android_account_id', 'android_authentication_android_account_id_foreign')
                ->references('id')->on('android_accounts');
        });

        Schema::create('google_play_actions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->boolean('should_comment');
            $table->unsignedBigInteger('comment_id')->nullable();
            $table->string('comment_type')->nullable();

            $table->morphs('promotable');

            $table->unsignedBigInteger('android_account_id');
            $table->foreign('android_account_id')->references('id')->on('android_accounts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('google_play_actions');
        Schema::dropIfExists('android_account_authentication_actions');
        Schema::dropIfExists('android_accounts');
    }
};
