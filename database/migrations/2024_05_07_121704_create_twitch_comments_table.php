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
        Schema::create('twitch_comments', function (Blueprint $table) {
            $table->id();
            $table->text('comment');

            $table->unsignedBigInteger('order_id');
            $table->foreign('order_id')->references('id')->on('orders');

            $table->timestamps();
        });

        Schema::table('twitch_actions', function (Blueprint $table) {
            $table->boolean('should_comment')->nullable()->after('should_subscribe');

            $table->unsignedBigInteger('twitch_comment_id')->after('should_comment')->nullable();
            $table->foreign('twitch_comment_id')->references('id')->on('twitch_comments');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('twitch_actions', function (Blueprint $table) {
            $table->dropForeign('twitch_actions_twitch_comment_id_foreign');
            $table->dropColumn('twitch_comment_id');
            $table->dropColumn('should_comment');
        });

        Schema::dropIfExists('twitch_comments');
    }
};
