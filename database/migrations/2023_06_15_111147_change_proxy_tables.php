<?php

use App\Networks\Google\Models\GoogleAccount;
use App\Networks\Kick\Models\KickAccount;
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
        Schema::create('proxiables', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('proxy_id');
            $table->morphs('proxiable');

            $table->foreign('proxy_id')->references('id')->on('proxies');
        });

        GoogleAccount::query()
            ->chunkById(100, function ($googleAccounts) {
                foreach ($googleAccounts as $googleAccount) {
                    DB::table('proxiables')->insert([
                        'proxy_id' => 1,
                        'proxiable_type' => 'google_account',
                        'proxiable_id' => $googleAccount->id,
                    ]);
                }
            });

        KickAccount::query()
            ->chunkById(100, function ($kickAccounts) {
                foreach ($kickAccounts as $kickAccount) {
                    DB::table('proxiables')->insert([
                        'proxy_id' => 1,
                        'proxiable_type' => 'kick_account',
                        'proxiable_id' => $kickAccount->id,
                    ]);
                }
            });

        Schema::dropIfExists('google_account_proxy');
        Schema::dropIfExists('kick_account_proxy');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

        Schema::create('google_account_proxy', function (Blueprint $table) {
            $table->unsignedBigInteger('google_account_id');
            $table->foreign('google_account_id')->references('id')->on('google_accounts');

            $table->unsignedBigInteger('proxy_id');
            $table->foreign('proxy_id')->references('id')->on('proxies');

            $table->unique(['google_account_id', 'proxy_id']);
        });

        GoogleAccount::query()
            ->chunkById(100, function ($googleAccounts) {
                foreach ($googleAccounts as $googleAccount) {
                    DB::table('google_account_proxy')->insert([
                        'google_account_id' => $googleAccount->id,
                        'proxy_id' => 1,
                    ]);
                }
            });

        Schema::create('kick_account_proxy', function (Blueprint $table) {
            $table->unsignedBigInteger('kick_account_id');
            $table->foreign('kick_account_id')->references('id')->on('kick_accounts');

            $table->unsignedBigInteger('proxy_id');
            $table->foreign('proxy_id')->references('id')->on('proxies');

            $table->unique(['kick_account_id', 'proxy_id']);
        });

        KickAccount::query()
            ->chunkById(100, function ($kickAccounts) {
                foreach ($kickAccounts as $kickAccount) {
                    DB::table('kick_account_proxy')->insert([
                        'kick_account_id' => $kickAccount->id,
                        'proxy_id' => 1,
                    ]);
                }
            });

        Schema::dropIfExists('proxiables');
    }
};
