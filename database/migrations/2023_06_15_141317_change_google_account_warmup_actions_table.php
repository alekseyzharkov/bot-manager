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
        Schema::table('google_account_warmup_actions', function (Blueprint $table) {
            $table->boolean('should_open_url')->after('id');
            $table->boolean('should_search_google')->after('id');
            $table->boolean('should_search_youtube')->after('id');
            $table->boolean('should_open_youtube_channel')->after('id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('google_account_warmup_actions', function (Blueprint $table) {
            $table->dropColumn('should_open_url');
            $table->dropColumn('should_search_google');
            $table->dropColumn('should_search_youtube');
            $table->dropColumn('should_open_youtube_channel');
        });
    }
};
