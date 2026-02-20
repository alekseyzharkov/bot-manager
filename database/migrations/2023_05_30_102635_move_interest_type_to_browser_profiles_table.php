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
        Schema::table('browser_profiles', function (Blueprint $table) {
            $table->string('interest_type')->after('fingerprint')->nullable();
        });

        Schema::table('google_accounts', function (Blueprint $table) {
            $table->dropColumn('interest_type');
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
            $table->dropColumn('interest_type');
        });

        Schema::table('google_accounts', function (Blueprint $table) {
            $table->string('interest_type')->after('country_code')->nullable();
        });
    }
};
