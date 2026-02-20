<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('google_account_proxy', function (Blueprint $table) {
            $table->unsignedBigInteger('google_account_id');
            $table->foreign('google_account_id')->references('id')->on('google_accounts');

            $table->unsignedBigInteger('proxy_id');
            $table->foreign('proxy_id')->references('id')->on('proxies');

            $table->unique(['google_account_id', 'proxy_id']);
        });

        app(DatabaseSeeder::class)->run();

        $googleAccounts = DB::table('google_accounts')->get();

        foreach ($googleAccounts as $googleAccount) {
            DB::table('google_account_proxy')->insert(['google_account_id' => $googleAccount->id, 'proxy_id' => 1]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('google_account_proxy');
    }
};
