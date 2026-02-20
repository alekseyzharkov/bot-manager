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
        Schema::create('emails', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->string('password');
            $table->timestamps();
        });

        Schema::create('kick_accounts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('status')->default('new');
            $table->unsignedBigInteger('email_id');
            $table->string('username');
            $table->string('password');
            $table->date('date_of_birth');
            $table->unsignedBigInteger('browser_profile_id');
            $table->timestamp('registered_at')->nullable();

            $table->timestamps();

            $table->foreign('browser_profile_id')->references('id')->on('browser_profiles');
            $table->foreign('email_id')->references('id')->on('emails');
        });

        Schema::create('kick_account_registration_actions', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('kick_account_id');
            $table->foreign('kick_account_id')->references('id')->on('kick_accounts');
        });

        Schema::create('kick_account_proxy', function (Blueprint $table) {
            $table->unsignedBigInteger('kick_account_id');
            $table->foreign('kick_account_id')->references('id')->on('kick_accounts');

            $table->unsignedBigInteger('proxy_id');
            $table->foreign('proxy_id')->references('id')->on('proxies');

            $table->unique(['kick_account_id', 'proxy_id']);
        });

        Schema::create('kick_channels', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('kick_channel_id');
            $table->unsignedBigInteger('remains_subscribers')->default(0);
            $table->timestamps();
        });

        Schema::create('kick_actions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->boolean('should_subscribe');

            $table->morphs('promotable');

            $table->unsignedBigInteger('kick_account_id');
            $table->foreign('kick_account_id')->references('id')->on('kick_accounts');
        });

        Schema::create('kick_action_order', function (Blueprint $table) {
            $table->unsignedBigInteger('order_id');
            $table->foreign('order_id')->references('id')->on('orders');

            $table->unsignedBigInteger('kick_action_id');
            $table->foreign('kick_action_id')->references('id')->on('kick_actions');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('kick_channels');
        Schema::dropIfExists('kick_action_order');
        Schema::dropIfExists('kick_actions');
        Schema::dropIfExists('kick_account_proxy');
        Schema::dropIfExists('kick_account_registration_actions');
        Schema::dropIfExists('kick_accounts');
        Schema::dropIfExists('emails');
    }
};
