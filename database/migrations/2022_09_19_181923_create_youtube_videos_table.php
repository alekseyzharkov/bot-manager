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
        Schema::create('youtube_videos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('youtube_video_id');

            $table->unsignedBigInteger('youtube_channel_id');
            $table->foreign('youtube_channel_id')->references('id')->on('youtube_channels');

            $table->unsignedBigInteger('remains_views')->default(0);
            $table->unsignedBigInteger('remains_likes')->default(0);
            $table->unsignedBigInteger('remains_dislikes')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('youtube_videos');
    }
};
