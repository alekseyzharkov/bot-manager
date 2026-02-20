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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('promotable_type')->nullable()->change();
            $table->unsignedBigInteger('promotable_id')->nullable()->change();
        });

        Schema::create('telegram_first_comment_actions', function (Blueprint $table) {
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
        Schema::dropIfExists('telegram_first_comment_actions');
    }
};
