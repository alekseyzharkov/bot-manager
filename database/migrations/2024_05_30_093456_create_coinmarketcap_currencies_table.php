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
        Schema::create('coinmarketcap_currencies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('coinmarketcap_actions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->boolean('should_add_to_watchlist');

            $table->morphs('promotable');

            $table->unsignedBigInteger('coinmarketcap_account_id');
            $table->foreign('coinmarketcap_account_id')->references('id')->on('coinmarketcap_accounts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('coinmarketcap_actions');
        Schema::dropIfExists('coinmarketcap_currencies');
    }
};
