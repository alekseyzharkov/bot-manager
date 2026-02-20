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
        Schema::create('kick_channel_stream_check_actions', function (Blueprint $table) {
            $table->id();
            $table->boolean('should_check_online');

            $table->morphs('promotable', 'kick_stream_check_promotable_type_promotable_index');

            $table->unsignedBigInteger('kick_account_id');
            $table->foreign('kick_account_id', 'kick_stream_check_promotable')
                ->references('id')->on('kick_accounts');
        });

        Schema::table('kick_actions', function (Blueprint $table) {
            $table->dropColumn('should_check_online');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('kick_channel_stream_check_actions');

        Schema::table('kick_actions', function (Blueprint $table) {
            $table->boolean('should_check_online')->after('id')->nullable();
        });
    }
};
