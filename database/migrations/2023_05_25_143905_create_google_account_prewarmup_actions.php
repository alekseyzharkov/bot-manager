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
        Schema::create('google_account_prewarmup_actions', function (Blueprint $table) {
            $table->id();

            $table->boolean('should_open_url');
            $table->boolean('should_search_google');
            $table->boolean('should_search_youtube');
            $table->boolean('should_open_youtube_channel');

            $table->smallInteger('sort_id');

            $table->unsignedBigInteger('google_account_id');
            $table->foreign('google_account_id')->references('id')->on('google_accounts');
        });

        Schema::table('google_accounts', function (Blueprint $table) {
            $table->string('interest_type')->after('country_code')->nullable();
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
            $table->dropColumn('interest_type');
        });

        Schema::dropIfExists('google_account_prewarmup_actions');
    }
};
