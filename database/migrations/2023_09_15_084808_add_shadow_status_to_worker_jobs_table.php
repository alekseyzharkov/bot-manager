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
        Schema::table('worker_jobs', function (Blueprint $table) {
            $table->string('status')->change();
        });

        Schema::table('kick_actions', function (Blueprint $table) {
            $table->integer('should_like_quantity')->after('should_comment')->nullable();
            $table->integer('should_watch_seconds')->after('should_comment')->nullable();
            $table->boolean('should_like')->after('should_comment')->nullable();
        });

        Schema::create('kick_clips', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('kick_clip_id');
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
        Schema::table('kick_actions', function (Blueprint $table) {
            $table->dropColumn('should_watch_seconds');
            $table->dropColumn('should_like_quantity');
            $table->dropColumn('should_like');
        });
    }
};
