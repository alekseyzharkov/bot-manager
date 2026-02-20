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
        Schema::create('trustpilot_reviews', function (Blueprint $table) {
            $table->id();
            $table->integer('score');
            $table->string('title');
            $table->text('review');
            $table->timestamp('date');
            $table->unsignedBigInteger('order_id');
            $table->timestamps();

            $table->foreign('order_id')->references('id')->on('orders');
        });

        Schema::table('trustpilot_actions', function (Blueprint $table) {
            $table->dropColumn('options');
            $table->dropColumn('should_review');
            $table->unsignedBigInteger('trustpilot_review_id')->after('id')->nullable();

            $table->foreign('trustpilot_review_id')->references('id')->on('trustpilot_reviews');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('trustpilot_actions', function (Blueprint $table) {
            $table->dropForeign('trustpilot_actions_trustpilot_review_id_foreign');
            $table->dropColumn('trustpilot_review_id');
            $table->json('options')->after('id');
            $table->boolean('should_review')->after('id');
        });

        Schema::dropIfExists('trustpilot_reviews');
    }
};
