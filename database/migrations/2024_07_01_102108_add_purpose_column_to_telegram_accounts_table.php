<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Networks\Telegram\Enums\TelegramPurpose;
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
        Schema::table('telegram_accounts', function (Blueprint $table) {
            $table->string('purpose')->nullable()->after('status');
        });

        DB::table('telegram_accounts')
            ->update(['purpose' => TelegramPurpose::basic]);

        Schema::table('telegram_accounts', function (Blueprint $table) {
            $table->string('purpose')->nullable(false)->change();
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
            $table->dropColumn('purpose');
        });
    }
};
