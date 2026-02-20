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
            $table->boolean('should_comment')->after('should_like')->nullable();
            $table->unsignedBigInteger('comment_id')->nullable()->after('should_comment');
            $table->string('comment_type')->nullable()->after('should_comment');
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
            $table->dropColumn('should_comment');
            $table->dropColumn('comment_type');
            $table->dropColumn('comment_id');
        });
    }
};
