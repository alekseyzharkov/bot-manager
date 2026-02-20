<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
        Schema::table('worker_jobs', function (Blueprint $table) {
            $table->dropForeign('worker_jobs_worker_id_foreign');
            $table->dropColumn('worker_id');
        });

        Schema::table('threads', function (Blueprint $table) {
            $table->unsignedBigInteger('proxy_id')->nullable()->after('id');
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
            $table->unsignedSmallInteger('worker_id')->nullable()->after('proxy_id');
            $table->foreign('worker_id')->references('id')->on('workers');
        });

        Schema::table('threads', function (Blueprint $table) {
            $table->dropForeign('threads_proxy_id_foreign');
            $table->dropColumn('proxy_id');
        });
    }
};
