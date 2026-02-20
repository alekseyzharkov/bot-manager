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
        Schema::create('youtube_comments', function (Blueprint $table) {
            $table->id();
            $table->text('comment');

            $table->unsignedBigInteger('order_id');
            $table->foreign('order_id')->references('id')->on('orders');

            $table->timestamps();
        });

        Schema::table('youtube_actions', function (Blueprint $table) {
            $table->boolean('should_comment')->nullable()->after('should_like');

            $table->unsignedBigInteger('youtube_comment_id')->after('should_comment')->nullable();
            $table->foreign('youtube_comment_id')->references('id')->on('youtube_comments');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('youtube_actions', function (Blueprint $table) {
            $table->dropForeign('youtube_actions_youtube_comment_id_foreign');
            $table->dropColumn('youtube_comment_id');
            $table->dropColumn('should_comment');
        });

        Schema::dropIfExists('youtube_comments');
    }
};
