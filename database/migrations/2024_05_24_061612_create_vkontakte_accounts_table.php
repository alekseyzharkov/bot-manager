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
        Schema::create('vkontakte_accounts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('status')->default('new');
            $table->string('phone_number');
            $table->string('password');
            $table->string('auth_code');
            $table->unsignedBigInteger('browser_profile_id');

            $table->timestamps();

            $table->foreign('browser_profile_id')->references('id')->on('browser_profiles');
        });

        Schema::create('vkontakte_account_authentication_actions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('vkontakte_account_id');
            $table->foreign('vkontakte_account_id', 'vkontakte_accounts_foreign')
                ->references('id')
                ->on('vkontakte_accounts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vkontakte_account_authentication_actions');
        Schema::dropIfExists('vkontakte_accounts');
    }
};
