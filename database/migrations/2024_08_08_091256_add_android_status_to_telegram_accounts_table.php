<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Enums\AccountStatus;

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
            $table->string('android_status')->after('status')->nullable();
        });

        DB::table('telegram_accounts')
            ->whereNull('android_status')
            ->update([
                'android_status' => AccountStatus::unauthorized->value,
            ]);

        Schema::table('telegram_accounts', function (Blueprint $table) {
            $table->string('android_status')->nullable(false)->change();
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
            $table->dropColumn('android_status');
        });
    }
};
