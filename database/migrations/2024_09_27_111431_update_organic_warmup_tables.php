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
        Schema::table('youtube_organic_warmup_actions', function (Blueprint $table) {
            $table->string('should_unsubscribe_channels')->after('id')->nullable();
            $table->boolean('should_unsubscribe')->after('id')->nullable();
        });

        Schema::table('google_account_warmup_actions', function (Blueprint $table) {
            $table->string('should_unsubscribe_channels')->after('should_open_url')->nullable();
            $table->boolean('should_unsubscribe')->after('should_open_url')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('youtube_organic_warmup_actions', function (Blueprint $table) {
            $table->dropColumn(['should_unsubscribe', 'should_unsubscribe_channels']);
        });

        Schema::table('google_account_warmup_actions', function (Blueprint $table) {
            $table->dropColumn(['should_unsubscribe', 'should_unsubscribe_channels']);
        });
    }
};
