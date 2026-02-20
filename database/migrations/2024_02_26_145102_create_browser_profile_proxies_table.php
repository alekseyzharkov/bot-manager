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
        Schema::create('browser_profile_proxy', function (Blueprint $table) {
            $table->unsignedBigInteger('proxy_id');
            $table->unsignedBigInteger('browser_profile_id');

            $table->foreign('proxy_id')->references('id')->on('proxies');
            $table->foreign('browser_profile_id')->references('id')->on('browser_profiles');
        });

        DB::table('browser_profiles')
            ->orderBy('id')
            ->each(function ($item) {
                DB::table('browser_profile_proxy')->insert([
                   'proxy_id' => $item->proxy_id,
                   'browser_profile_id' => $item->id,
                ]);
            });

        Schema::table('browser_profiles', function (Blueprint $table) {
            $table->dropForeign('browser_profiles_proxy_id_foreign');
            $table->dropColumn('proxy_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('browser_profiles', function (Blueprint $table) {
            $table->unsignedBigInteger('proxy_id')->nullable();
            $table->foreign('proxy_id')->references('id')->on('proxies');
        });

        DB::table('browser_profile_proxy')
            ->orderBy('browser_profile_id')
            ->each(function ($item) {
                DB::table('browser_profiles')
                    ->where('id', $item->browser_profile_id)
                    ->update([
                        'proxy_id' => $item->proxy_id,
                    ]);
            });

        Schema::table('browser_profiles', function (Blueprint $table) {
            $table->unsignedBigInteger('proxy_id')->nullable(false)->change();
        });

        Schema::dropIfExists('browser_profile_proxy');
    }
};
