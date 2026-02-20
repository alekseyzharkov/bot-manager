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
        Schema::create('coinmarketcap_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('coinmarketcap_profile_id');
            $table->timestamps();
        });

        Schema::table('coinmarketcap_actions', function (Blueprint $table) {
            $table->boolean('should_follow')->after('should_add_to_watchlist')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('coinmarketcap_profiles');

        Schema::table('coinmarketcap_actions', function (Blueprint $table) {
            $table->dropColumn(['should_follow']);
        });
    }
};
