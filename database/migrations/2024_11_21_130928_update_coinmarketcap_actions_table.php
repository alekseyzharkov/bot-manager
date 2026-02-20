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
        Schema::table('coinmarketcap_actions', function (Blueprint $table) {
            $table->boolean('should_vote_positive')->after('should_comment')->nullable();
            $table->boolean('should_vote_negative')->after('should_comment')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('coinmarketcap_actions', function (Blueprint $table) {
            $table->dropColumn(['should_vote_positive', 'should_vote_negative']);
        });
    }
};
