<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('telegram_accounts', function (Blueprint $table) {
            $table->string('type')->after('status')->nullable();
        });

        DB::table('telegram_accounts')->update(['type' => 'standard']);

        Schema::table('telegram_accounts', function (Blueprint $table) {
            $table->string('type')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('telegram_accounts', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
