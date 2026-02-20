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
        Schema::create('coinmarketcap_accounts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('status');
            $table->string('coinmarketcap_username')->nullable();
            $table->unsignedBigInteger('browser_profile_id');

            $table->timestamps();

            $table->foreign('browser_profile_id')->references('id')->on('browser_profiles');
        });

        Schema::create('coinmarketcap_account_registration_actions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('coinmarketcap_account_id');
            $table->foreign('coinmarketcap_account_id', 'coinmarketcap_accounts_foreign')
                ->references('id')
                ->on('coinmarketcap_accounts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('coinmarketcap_account_registration_actions');
        Schema::dropIfExists('coinmarketcap_accounts');
    }
};
