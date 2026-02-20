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
        Schema::create('telegram_accounts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('status')->default('new');
            $table->string('phone_number');
            $table->string('password');

            $table->unsignedBigInteger('browser_profile_id');

            $table->timestamp('authenticated_at')->nullable();
            $table->timestamps();

            $table->foreign('browser_profile_id')->references('id')->on('browser_profiles');
        });

        Schema::create('telegram_account_authentication_actions', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('authentication_code')->nullable();
            $table->unsignedBigInteger('telegram_account_id');
            $table->foreign('telegram_account_id', 'telegram_accounts_foreign')
                ->references('id')
                ->on('telegram_accounts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('telegram_account_authentication_actions');
        Schema::dropIfExists('telegram_accounts');
    }
};
