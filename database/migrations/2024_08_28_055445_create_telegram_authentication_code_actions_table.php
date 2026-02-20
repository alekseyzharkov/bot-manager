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
        Schema::create('telegram_authentication_code_actions', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('telegram_account_id');
            $table->foreign('telegram_account_id')->references('id')->on('telegram_accounts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('telegram_authentication_code_actions');
    }
};
