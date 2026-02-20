<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Laravel\Fortify\Fortify;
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
        Schema::table('worker_jobs', function (Blueprint $table) {
            $table->unsignedBigInteger('proxy_id')->after('status');
        });

        Schema::table('worker_jobs', function (Blueprint $table) {
            $table->foreign('proxy_id')->references('id')->on('proxies');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('worker_jobs', function (Blueprint $table) {

            $table->dropForeign(['proxy_id']);
            $table->dropColumn('proxy_id');
        });
    }
};
