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
        Schema::table('twitter_accounts', function (Blueprint $table) {
            $table->unsignedInteger('email_id')->after('twitter_nickname')->nullable();
            $table->string('password')->after('twitter_nickname')->nullable();
            $table->json('options')->after('twitter_nickname')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('twitter_accounts', function (Blueprint $table) {
            $table->dropColumn('email_id');
            $table->dropColumn('password');
            $table->dropColumn('options');
        });
    }
};
