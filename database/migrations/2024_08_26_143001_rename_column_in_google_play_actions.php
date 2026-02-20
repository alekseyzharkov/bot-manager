<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Networks\GooglePlay\Models\GooglePlayAction;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('google_play_actions', function (Blueprint $table) {
            $table->unsignedBigInteger('google_account_id')->nullable()->after('id');
            $table->foreign('google_account_id')->references('id')->on('google_accounts');
        });

        GooglePlayAction::query()
            ->eachById(function (GooglePlayAction $action) {
                $action->update([
                    'google_account_id' => DB::table('google_accounts')
                        ->where('android_account_id', $action->android_account_id)
                        ->first()
                        ?->id,
                ]);
            });

        Schema::table('google_play_actions', function (Blueprint $table) {
            $table->dropForeign('google_play_actions_android_account_id_foreign');
            $table->dropColumn('android_account_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('google_play_actions', function (Blueprint $table) {
            $table->unsignedBigInteger('android_account_id')->nullable()->after('id');
            $table->foreign('android_account_id')->references('id')->on('android_accounts');
        });

        GooglePlayAction::query()
            ->eachById(function (GooglePlayAction $action) {
                $action->update([
                    'android_account_id' => DB::table('google_accounts')
                        ->where('id', $action->google_account_id)
                        ->first()
                        ?->android_account_id,
                ]);
            });

        Schema::table('google_play_actions', function (Blueprint $table) {
            $table->dropForeign('google_play_actions_google_account_id_foreign');
            $table->dropColumn('google_account_id');
        });
    }
};
