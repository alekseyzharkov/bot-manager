<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement(
            "ALTER TABLE `google_accounts` CHANGE `status` `status`
            enum(
                'new',
                'registered',
                'registration_failed',
                'phone_added',
                'warmup',
                'active',
                'banned'
            )"
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement(
            "ALTER TABLE `google_accounts` CHANGE `status` `status`
            enum(
                'new',
                'registered',
                'registration_failed',
                'warmup',
                'active',
                'banned'
            )"
        );
    }
};
