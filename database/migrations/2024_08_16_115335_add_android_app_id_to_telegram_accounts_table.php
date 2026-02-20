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
        Schema::table('telegram_accounts', function (Blueprint $table) {
            $table->unsignedInteger('android_application_id')->nullable()->after('id');
            $table->unsignedBigInteger('android_account_id')->nullable()->after('id');

            $table->foreign('android_account_id')->references('id')->on('android_accounts');
        });

        Schema::table('worker_jobs', function (Blueprint $table) {
            $table->unsignedBigInteger('android_account_id')->nullable()->after('browser_profile_id');
        });

        Schema::table('threads', function (Blueprint $table) {
            $table->unsignedBigInteger('android_account_id')->nullable()->after('browser_profile_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('telegram_accounts', function (Blueprint $table) {
            $table->dropColumn('android_application_id');
            $table->dropForeign('telegram_accounts_android_account_id_foreign');
            $table->dropColumn('android_account_id');
        });

        Schema::table('worker_jobs', function (Blueprint $table) {
            $table->dropColumn('android_account_id');
        });

        Schema::table('threads', function (Blueprint $table) {
            $table->dropColumn('android_account_id');
        });
    }
};
