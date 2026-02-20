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
        Schema::create('twitter_account_warmup_actions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('twitter_account_id');
            $table->foreign('twitter_account_id')->references('id')->on('twitter_accounts');
        });

        Schema::table('twitter_accounts', function (Blueprint $table) {
            $table->integer('warmup_count')->after('browser_profile_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('twitter_accounts', function (Blueprint $table) {
            $table->dropColumn('warmup_count');
        });

        Schema::dropIfExists('twitter_account_warmup_actions');
    }
};
