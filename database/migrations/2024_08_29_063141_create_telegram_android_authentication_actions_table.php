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
        Schema::create('telegram_android_authentication_actions', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('authentication_code')->nullable();
            $table->unsignedBigInteger('telegram_account_id');
            $table->foreign('telegram_account_id', 'telegram_android_accounts_foreign')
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
        Schema::dropIfExists('telegram_android_authentication_actions');
    }
};
