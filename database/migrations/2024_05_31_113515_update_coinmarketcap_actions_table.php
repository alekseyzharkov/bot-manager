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
        Schema::table('coinmarketcap_actions', function (Blueprint $table) {
            $table->boolean('should_like')->after('should_add_to_watchlist')->nullable();
            $table->boolean('should_repost')->after('should_add_to_watchlist')->nullable();
            $table->boolean('should_comment')->after('should_add_to_watchlist')->nullable();
            $table->unsignedBigInteger('comment_id')->after('should_comment')->nullable();
            $table->string('comment_type')->after('should_comment')->nullable();
        });

        Schema::create('coinmarketcap_posts', function (Blueprint $table) {
            $table->id();
            $table->string('coinmarketcap_post_id');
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
        Schema::table('coinmarketcap_actions', function (Blueprint $table) {
            $table->dropColumn(['should_like', 'should_repost', 'should_comment', 'comment_id', 'comment_type']);
        });

        Schema::dropIfExists('coinmarketcap_posts');
    }
};
