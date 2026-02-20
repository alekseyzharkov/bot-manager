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
        Schema::create('twitch_accounts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('status')->default('new');
            $table->string('username');
            $table->string('password');
            $table->date('date_of_birth');
            $table->unsignedBigInteger('browser_profile_id');
            $table->unsignedBigInteger('email_id');

            $table->timestamp('registered_at')->nullable();
            $table->timestamps();

            $table->foreign('browser_profile_id')->references('id')->on('browser_profiles');
            $table->foreign('email_id')->references('id')->on('emails');
        });

        Schema::create('twitch_account_registration_actions', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('twitch_account_id');
            $table->foreign('twitch_account_id', 'twitch_accounts_foreign')
                ->references('id')
                ->on('twitch_accounts');
        });

        Schema::create('twitch_channels', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('twitch_channel_id');
            $table->timestamps();
        });

        Schema::create('twitch_actions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->boolean('should_subscribe');

            $table->morphs('promotable');

            $table->unsignedBigInteger('twitch_account_id');
            $table->foreign('twitch_account_id')->references('id')->on('twitch_accounts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('twitch_actions');
        Schema::dropIfExists('twitch_channels');
        Schema::dropIfExists('twitch_account_registration_actions');
        Schema::dropIfExists('twitch_accounts');
    }
};
