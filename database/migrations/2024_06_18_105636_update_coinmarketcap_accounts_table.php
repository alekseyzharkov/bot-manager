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
        Schema::create('coinmarketcap_account_warmup_actions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('coinmarketcap_account_id');
            $table->foreign('coinmarketcap_account_id', 'coinmarketcap_warmup_actions_coinmarketcap_id_foreign')
                ->references('id')
                ->on('coinmarketcap_accounts');
        });

        Schema::table('coinmarketcap_accounts', function (Blueprint $table) {
            $table->unsignedBigInteger('warmup_count')->after('browser_profile_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('coinmarketcap_accounts', function (Blueprint $table) {
            $table->dropColumn('warmup_count');
        });

        Schema::dropIfExists('coinmarketcap_account_warmup_actions');
    }
};
