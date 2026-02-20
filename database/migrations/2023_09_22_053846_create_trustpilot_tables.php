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
        Schema::create('trustpilot_accounts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('status')->default('new');
            $table->string('display_name');
            $table->string('country_code');
            $table->unsignedBigInteger('browser_profile_id');
            $table->unsignedBigInteger('email_id');

            $table->timestamp('registered_at')->nullable();
            $table->timestamps();

            $table->foreign('browser_profile_id')->references('id')->on('browser_profiles');
            $table->foreign('email_id')->references('id')->on('emails');
        });

        Schema::create('trustpilot_account_registration_actions', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('trustpilot_account_id');
            $table->foreign('trustpilot_account_id', 'trustpilot_accounts_foreign')
                ->references('id')
                ->on('trustpilot_accounts');
        });

        Schema::create('trustpilot_companies', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('trustpilot_company_name');
            $table->timestamps();
        });

        Schema::create('trustpilot_actions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->boolean('should_review');
            $table->json('options');

            $table->morphs('promotable');

            $table->unsignedBigInteger('trustpilot_account_id');
            $table->foreign('trustpilot_account_id')->references('id')->on('trustpilot_accounts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('trustpilot_actions');
        Schema::dropIfExists('trustpilot_companies');
        Schema::dropIfExists('trustpilot_account_registration_actions');
        Schema::dropIfExists('trustpilot_accounts');
    }
};
