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
        Schema::create('youtube_actions', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->boolean('should_subscribe');
            $table->boolean('should_like');
            $table->boolean('should_dislike');

            $table->enum('source', [
                'search',
                'suggested',
                'channel_page',
                'direct',
            ]);

            $table->string('search_keyword')->nullable();

            $table->string('enter_url');
            $table->enum('enter_url_type', [
                'channel_page',
                'video_page',
                'another_video_page',
                'index',
            ]);

            $table->unsignedSmallInteger('watchtime_seconds');

            $table->morphs('promotable');

            $table->unsignedBigInteger('google_account_id');
            $table->foreign('google_account_id')->references('id')->on('google_accounts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('youtube_actions');
    }
};
