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
        Schema::dropIfExists('yappy_account_registration_actions');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('yappy_account_registration_actions', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('yappy_account_id');
            $table->foreign('yappy_account_id')->references('id')->on('yappy_accounts');
        });
    }
};
