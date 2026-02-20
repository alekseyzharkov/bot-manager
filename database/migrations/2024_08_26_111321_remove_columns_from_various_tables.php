<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('google_accounts', function (Blueprint $table) {
            $table->unsignedBigInteger('android_account_id')->nullable()->after('browser_profile_id');
            $table->foreign('android_account_id')->references('id')->on('android_accounts');
        });

        DB::table('android_accounts')
            ->eachById(function ($androidAccountItem) {
                DB::table('google_accounts')
                    ->where('browser_profile_id', $androidAccountItem->browser_profile_id)
                    ->update([
                        'android_account_id' => $androidAccountItem->id,
                    ]);
            });

        Schema::table('android_accounts', function (Blueprint $table) {
            $table->dropForeign('android_accounts_browser_profile_id_foreign');
            $table->dropColumn('browser_profile_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('android_accounts', function (Blueprint $table) {
            $table->unsignedBigInteger('browser_profile_id')->nullable();
            $table->foreign('browser_profile_id')->references('id')->on('browser_profiles');
        });

        DB::table('google_accounts')
            ->whereNotNull('android_account_id')
            ->eachById(function ($googleAccount) {
                DB::table('android_accounts')
                    ->where('id', $googleAccount->android_account_id)
                    ->update([
                        'browser_profile_id' => $googleAccount->browser_profile_id,
                    ]);
            });

        Schema::table('google_accounts', function (Blueprint $table) {
            $table->dropForeign('google_accounts_android_account_id_foreign');
            $table->dropColumn('android_account_id');
        });
    }
};
