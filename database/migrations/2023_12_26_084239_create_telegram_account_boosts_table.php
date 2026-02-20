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
        Schema::create('telegram_account_boosts', function (Blueprint $table) {
            $table->id();
            $table->string('status');
            $table->dateTime('deployed_at')->nullable();
            $table->dateTime('frees_at')->nullable();

            $table->unsignedBigInteger('telegram_account_id')->nullable(false);
            $table->foreign('telegram_account_id')->references('id')->on('telegram_accounts');

            $table->timestamps();
        });

        Schema::table('telegram_actions', function (Blueprint $table) {
            $table->unsignedBigInteger('telegram_account_boost_id')->nullable();
            $table->foreign('telegram_account_boost_id')->references('id')->on('telegram_account_boosts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('telegram_actions', function (Blueprint $table) {
            $table->dropForeign('telegram_actions_telegram_account_boost_id_foreign');
            $table->dropColumn('telegram_account_boost_id');
        });

        Schema::dropIfExists('telegram_account_boosts');
    }
};
