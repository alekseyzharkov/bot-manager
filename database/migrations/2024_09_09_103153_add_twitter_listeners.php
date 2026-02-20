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
        Schema::table('twitter_actions', function (Blueprint $table) {
            $table->unsignedInteger('should_listen_minutes')->nullable()->after('should_like');
        });

        Schema::create('twitter_spaces', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('twitter_space_id');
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
        Schema::table('twitter_actions', function (Blueprint $table) {
            $table->dropColumn('should_listen_minutes');
        });

        Schema::dropIfExists('twitter_spaces');
    }
};
