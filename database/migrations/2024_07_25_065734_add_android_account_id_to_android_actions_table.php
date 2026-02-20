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
        Schema::table('android_application_actions', function (Blueprint $table) {
            $table->unsignedBigInteger('android_account_id')->after('id')->nullable();
        });

        DB::table('android_application_actions')
            ->select([
                'android_account_applications.android_account_id as android_account_id',
                'android_application_actions.id as id'
            ])
            ->join(
                'android_account_applications',
                'android_account_applications.id',
                '=',
                'android_application_actions.android_account_application_id'
            )
            ->eachById(function ($item) {
                DB::table('android_application_actions')
                    ->where('id', $item->id)
                    ->update([
                        'android_account_id' => $item->android_account_id,
                    ]);
            });

        Schema::table('android_application_actions', function (Blueprint $table) {
            $table->unsignedBigInteger('android_account_id')->nullable(false)->change();

            $table->foreign('android_account_id')->references('id')->on('android_accounts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('android_application_actions', function (Blueprint $table) {
            $table->dropForeign('android_application_actions_android_account_id_foreign');
            $table->dropColumn('android_account_id');
        });
    }
};
