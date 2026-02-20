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
        Schema::create('linkedin_accounts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('status')->default('new');
            $table->unsignedBigInteger('browser_profile_id');

            $table->timestamp('registered_at')->nullable();
            $table->timestamps();

            $table->foreign('browser_profile_id')->references('id')->on('browser_profiles');
        });

        Schema::create('linkedin_account_registration_actions', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('linkedin_account_id');
            $table->foreign('linkedin_account_id', 'linkedin_accounts_foreign')
                ->references('id')
                ->on('linkedin_accounts');
        });

        Schema::create('linkedin_profiles', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('linkedin_profile_id');
            $table->timestamps();
        });

        Schema::create('linkedin_companies', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('linkedin_company_id');
            $table->timestamps();
        });

        Schema::create('linkedin_posts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('linkedin_post_id');
            $table->timestamps();
        });

        Schema::create('linkedin_actions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->boolean('should_follow_company');
            $table->boolean('should_follow_profile');
            $table->boolean('should_react');

            $table->morphs('promotable');

            $table->unsignedBigInteger('linkedin_account_id');
            $table->foreign('linkedin_account_id')->references('id')->on('linkedin_accounts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('linkedin_actions');
        Schema::dropIfExists('linkedin_posts');
        Schema::dropIfExists('linkedin_companies');
        Schema::dropIfExists('linkedin_profiles');
        Schema::dropIfExists('linkedin_account_registration_actions');
        Schema::dropIfExists('linkedin_accounts');
    }
};
