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
            $table->dropColumn('sort_id');
        });
        Schema::table('youtube_organic_warmup_actions', function (Blueprint $table) {
            $table->dropColumn('sort_id');
        });
        Schema::table('google_account_prewarmup_actions', function (Blueprint $table) {
            $table->dropColumn('sort_id');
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
            $table->smallInteger('sort_id')->after('id')->nullable();
        });
        Schema::table('youtube_organic_warmup_actions', function (Blueprint $table) {
            $table->smallInteger('sort_id')->after('id')->nullable();
        });
        Schema::table('google_account_prewarmup_actions', function (Blueprint $table) {
            $table->smallInteger('sort_id')->after('id')->nullable();
        });
    }
};
