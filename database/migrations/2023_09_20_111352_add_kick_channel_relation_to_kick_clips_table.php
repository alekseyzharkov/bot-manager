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
        Schema::table('kick_clips', function (Blueprint $table) {
            $table->unsignedBigInteger('kick_channel_id')->after('kick_clip_id');

            $table->foreign('kick_channel_id')->references('id')->on('kick_channels');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('kick_clips', function (Blueprint $table) {
            $table->dropForeign('kick_clips_kick_channel_id_foreign');

            $table->dropColumn('kick_channel_id');
        });
    }
};
