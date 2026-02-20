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
        Schema::create('coingecko_accounts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('status');
            $table->unsignedBigInteger('browser_profile_id');
            $table->unsignedBigInteger('warmup_count')->nullable();

            $table->timestamps();

            $table->foreign('browser_profile_id')->references('id')->on('browser_profiles');
        });

        Schema::create('coingecko_account_registration_actions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('coingecko_account_id');
            $table->foreign('coingecko_account_id', 'coingecko_accounts_foreign')
                ->references('id')
                ->on('coingecko_accounts');
        });

        Schema::create('coingecko_account_warmup_actions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('coingecko_account_id');
            $table->foreign('coingecko_account_id', 'coingecko_warmup_actions_coingecko_id_foreign')
                ->references('id')
                ->on('coingecko_accounts');
        });

        Schema::create('coingecko_currencies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('coingecko_actions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->boolean('should_add_to_watchlist');

            $table->morphs('promotable');

            $table->unsignedBigInteger('coingecko_account_id');
            $table->foreign('coingecko_account_id')->references('id')->on('coingecko_accounts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('coingecko_actions');
        Schema::dropIfExists('coingecko_currencies');
        Schema::dropIfExists('coingecko_account_warmup_actions');
        Schema::dropIfExists('coingecko_account_registration_actions');
        Schema::dropIfExists('coingecko_accounts');
    }
};
