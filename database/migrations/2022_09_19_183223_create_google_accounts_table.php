<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('google_accounts', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->enum('status', [
                'new',
                'registered',
                'registration_failed',
                'warmup',
                'active',
                'banned',
            ])->default('new');

            $table->unsignedBigInteger('browser_profile_id');
            $table->foreign('browser_profile_id')->references('id')->on('browser_profiles');

            $table->string('first_name');
            $table->string('last_name');
            $table->string('login');
            $table->string('email');
            $table->string('password');
            $table->date('date_of_birth');

            $table->enum('gender', ['male', 'female']);
            $table->string('country_code', 2);

            $table->string('otp_secret')->nullable();

            $table->unsignedBigInteger('today_subscribes_count')->default(0);
            $table->unsignedBigInteger('total_subscribes_count')->default(0);
            $table->unsignedBigInteger('today_likes_or_dislikes_count')->default(0);
            $table->unsignedBigInteger('total_likes_or_dislikes_count')->default(0);
            $table->unsignedBigInteger('today_views_count')->default(0);
            $table->unsignedBigInteger('total_views_count')->default(0);

            $table->timestamp('registered_at')->nullable();

            $table->unsignedSmallInteger('warmup_count')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('google_accounts');
    }
};
