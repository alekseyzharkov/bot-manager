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
        Schema::table('youtube_channels', function (Blueprint $table) {
            $table->dropColumn('remains_subscribers');
        });
        Schema::table('youtube_videos', function (Blueprint $table) {
            $table->dropColumn('remains_views');
            $table->dropColumn('remains_likes');
        });

        Schema::table('kick_channels', function (Blueprint $table) {
            $table->dropColumn('remains_subscribers');
        });

        Schema::table('yappy_profiles', function (Blueprint $table) {
            $table->dropColumn('remains_subscribers');
        });
        Schema::table('yappy_videos', function (Blueprint $table) {
            $table->dropColumn('remains_views');
            $table->dropColumn('remains_likes');
        });

        Schema::table('google_accounts', function (Blueprint $table) {
            $table->dropColumn('today_subscribes_count');
            $table->dropColumn('total_subscribes_count');
            $table->dropColumn('today_likes_count');
            $table->dropColumn('total_likes_count');
            $table->dropColumn('today_views_count');
            $table->dropColumn('total_views_count');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('youtube_channels', function (Blueprint $table) {
            $table->unsignedBigInteger('remains_subscribers');
        });
        Schema::table('youtube_videos', function (Blueprint $table) {
            $table->unsignedBigInteger('remains_views');
            $table->unsignedBigInteger('remains_likes');
        });

        Schema::table('kick_channels', function (Blueprint $table) {
            $table->unsignedBigInteger('remains_subscribers');
        });

        Schema::table('yappy_profiles', function (Blueprint $table) {
            $table->unsignedBigInteger('remains_subscribers');
        });
        Schema::table('yappy_videos', function (Blueprint $table) {
            $table->unsignedBigInteger('remains_views');
            $table->unsignedBigInteger('remains_likes');
        });

        Schema::table('google_accounts', function (Blueprint $table) {
            $table->unsignedBigInteger('today_subscribes_count')->default(0);
            $table->unsignedBigInteger('total_subscribes_count')->default(0);
            $table->unsignedBigInteger('today_likes_count')->default(0);
            $table->unsignedBigInteger('total_likes_count')->default(0);
            $table->unsignedBigInteger('today_views_count')->default(0);
            $table->unsignedBigInteger('total_views_count')->default(0);
        });
    }
};
