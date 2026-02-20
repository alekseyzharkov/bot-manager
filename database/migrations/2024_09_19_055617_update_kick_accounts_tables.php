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
        Schema::table('kick_accounts', function (Blueprint $table) {
            $table->unsignedBigInteger('nickname_id')->after('status')->nullable();

            $table->foreign('nickname_id')->references('id')->on('nicknames');
        });

        Schema::table('kick_actions', function (Blueprint $table) {
            $table->unsignedBigInteger('nickname_id')->after('id')->nullable();

            $table->foreign('nickname_id')->references('id')->on('nicknames');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('kick_accounts', function (Blueprint $table) {
            $table->dropForeign('kick_accounts_nickname_id_foreign');
            $table->dropColumn('nickname_id');
        });

        Schema::table('kick_actions', function (Blueprint $table) {
            $table->dropForeign('kick_actions_nickname_id_foreign');
            $table->dropColumn('nickname_id');
        });
    }
};
