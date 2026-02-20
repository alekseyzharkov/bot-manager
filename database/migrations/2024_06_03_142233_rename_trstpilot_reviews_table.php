<?php

use Illuminate\Database\Migrations\Migration;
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
        Schema::rename('trustpilot_reviews', 'scored_reviews');

        DB::table('commentables')
            ->where('commentable_type', 'trustpilot_review')
            ->update(['commentable_type' => 'scored_review']);

        DB::table('trustpilot_actions')
            ->where('comment_type', 'trustpilot_review')
            ->update(['comment_type' => 'scored_review']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::rename('scored_reviews', 'trustpilot_reviews');

        DB::table('commentables')
            ->where('commentable_type', 'scored_review')
            ->update(['commentable_type' => 'trustpilot_review']);

        DB::table('trustpilot_actions')
            ->where('comment_type', 'scored_review')
            ->update(['comment_type' => 'trustpilot_review']);
    }
};
