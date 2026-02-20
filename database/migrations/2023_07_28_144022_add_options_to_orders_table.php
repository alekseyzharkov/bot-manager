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
        Schema::table('orders', function (Blueprint $table) {
            $table->json('options')->after('url');
        });

        Schema::table('kick_actions', function (Blueprint $table) {
            $table->boolean('should_comment')->after('should_subscribe');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('options');
        });

        Schema::table('kick_actions', function (Blueprint $table) {
            $table->dropColumn('should_comment');
        });
    }
};
