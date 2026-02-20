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
        Schema::table('services', function (Blueprint $table) {
            $table->string('type')->change();
        });

        Schema::table('google_accounts', function (Blueprint $table) {
            $table->renameColumn('today_likes_or_dislikes_count', 'today_likes_count');
            $table->renameColumn('total_likes_or_dislikes_count', 'total_likes_count');
        });

        Schema::table('youtube_actions', function (Blueprint $table) {
            $table->dropColumn('should_dislike');
        });

        Schema::table('youtube_videos', function (Blueprint $table) {
            $table->dropColumn('remains_dislikes');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('google_accounts', function (Blueprint $table) {
            $table->renameColumn('today_likes_count', 'today_likes_or_dislikes_count');
        });

        Schema::table('youtube_actions', function (Blueprint $table) {
            $table->boolean('should_dislike')->after('should_like');
        });

        Schema::table('youtube_videos', function (Blueprint $table) {
            $table->unsignedBigInteger('remains_dislikes')->default(0)->after('remains_likes');
        });
    }
};
