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
            $table->string('first_name')->after('password')->nullable();
            $table->string('last_name')->after('password')->nullable();
            $table->string('gender')->after('password')->nullable();
            $table->string('country_code')->after('password')->nullable();
            $table->dateTime('date_of_birth')->after('password')->nullable();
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
            $table->dropColumn([
                'first_name',
                'last_name',
                'gender',
                'country_code',
                'date_of_birth',
            ]);
        });
    }
};
