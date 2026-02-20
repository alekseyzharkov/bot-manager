<?php

use App\Networks\Twitch\Models\TwitchAccount;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
        Schema::create('nicknames', function (Blueprint $table) {
            $table->id();
            $table->string('nickname');
        });

        Schema::table('twitch_accounts', function (Blueprint $table) {
            $table->unsignedBigInteger('nickname_id')->after('status')->nullable();

            $table->foreign('nickname_id')->references('id')->on('nicknames');
        });

        TwitchAccount::query()
            ->whereNull('nickname_id')
            ->orderBy('id')
            ->each(function ($item) {
                $nicknameId = DB::table('nicknames')->insertGetId([
                    'nickname' => $item->username,
                ]);
                $item->nickname_id = $nicknameId;
                $item->save();
            });

        Schema::table('twitch_accounts', function (Blueprint $table) {
            $table->unsignedBigInteger('nickname_id')->nullable(false)->change();
            $table->dropColumn('username');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('twitch_accounts', function (Blueprint $table) {
            $table->string('username')->after('status')->nullable();
        });

        TwitchAccount::query()
            ->whereNull('username')
            ->orderBy('id')
            ->each(function ($item) {
                $nickname = DB::table('nicknames')->find($item->nickname_id);
                $item->username = $nickname->nickname;
                $item->save();
            });

        Schema::table('twitch_accounts', function (Blueprint $table) {
            $table->string('username')->nullable(false)->change();
            $table->dropForeign('twitch_accounts_nickname_id_foreign');
            $table->dropColumn('nickname_id');
        });

        Schema::dropIfExists('nicknames');
    }
};
