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
        Schema::table('telegram_bot_referrals_actions', function (Blueprint $table) {
            $table->morphs('promotable', 'telegram_bot_actions_promotable_id_index');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('telegram_bot_referrals_actions', function (Blueprint $table) {
            $table->dropMorphs('promotable', 'telegram_bot_actions_promotable_id_index');
        });
    }
};
