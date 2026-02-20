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
        Schema::create('twitch_channel_followers_check_actions', function (Blueprint $table) {
            $table->id();
            $table->morphs('promotable', 'twitch_followers_check_promotable_type_promotable_index');

            $table->unsignedBigInteger('twitch_account_id');
            $table->foreign('twitch_account_id', 'twitch_followers_check_promotable')
                ->references('id')->on('twitch_accounts');
        });

        Schema::table('kick_channel_followers_check_actions', function (Blueprint $table) {
            $table->dropColumn('should_check_counter');
        });

        Schema::table('kick_channel_stream_check_actions', function (Blueprint $table) {
            $table->dropColumn('should_check_online');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('twitch_channel_followers_check_actions');
    }
};
