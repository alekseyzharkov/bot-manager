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
        Schema::table('google_accounts', function (Blueprint $table) {
            $table->dropColumn('validated_phone_number');
        });

        Schema::create('phone_numbers', function (Blueprint $table) {
            $table->id();
            $table->string('phone_number');
            $table->timestamps();
        });

        Schema::create('google_account_phone_number', function (Blueprint $table) {
            $table->unsignedBigInteger('google_account_id');
            $table->unsignedBigInteger('phone_number_id');

            $table->foreign('google_account_id')->references('id')->on('google_accounts');
            $table->foreign('phone_number_id')->references('id')->on('phone_numbers');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('google_account_phone_number');

        Schema::dropIfExists('phone_numbers');

        Schema::table('google_accounts', function (Blueprint $table) {
            $table->json('validated_phone_number')->nullable()->after('country_code');
        });
    }
};
