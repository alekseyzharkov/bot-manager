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
        Schema::create('android_applications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('android_account_applications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('android_account_id');
            $table->unsignedBigInteger('android_application_id');
            $table->string('status');
            $table->dateTime('installed_at')->nullable();

            $table->foreign('android_account_id')->references('id')->on('android_accounts');
            $table->foreign('android_application_id')->references('id')->on('android_applications');
        });

        Schema::create('android_application_actions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->boolean('should_install')->nullable();

            $table->unsignedBigInteger('android_account_application_id');
            $table->foreign('android_account_application_id', 'android_account_applications_foreign')
                ->references('id')
                ->on('android_account_applications');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('android_application_actions');
        Schema::dropIfExists('android_account_applications');
        Schema::dropIfExists('android_applications');
    }
};
