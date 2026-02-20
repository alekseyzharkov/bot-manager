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
        Schema::create('tripadvisor_accounts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('status');
            $table->unsignedBigInteger('browser_profile_id');

            $table->timestamps();

            $table->foreign('browser_profile_id')->references('id')->on('browser_profiles');
        });

        Schema::create('tripadvisor_account_registration_actions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('tripadvisor_account_id');
            $table->foreign('tripadvisor_account_id', 'tripadvisor_accounts_foreign')
                ->references('id')
                ->on('tripadvisor_accounts');
        });

        Schema::create('tripadvisor_urls', function (Blueprint $table) {
            $table->id();
            $table->string('url');
            $table->timestamps();
        });

        Schema::create('tripadvisor_actions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->boolean('should_comment')->nullable();
            $table->unsignedBigInteger('comment_id')->nullable();
            $table->string('comment_type')->nullable();

            $table->morphs('promotable');

            $table->unsignedBigInteger('tripadvisor_account_id');
            $table->foreign('tripadvisor_account_id')->references('id')->on('tripadvisor_accounts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tripadvisor_actions');
        Schema::dropIfExists('tripadvisor_urls');
        Schema::dropIfExists('tripadvisor_account_registration_actions');
        Schema::dropIfExists('tripadvisor_accounts');
    }
};
