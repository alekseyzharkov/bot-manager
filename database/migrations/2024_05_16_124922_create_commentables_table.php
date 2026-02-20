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
        Schema::create('commentables', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->morphs('commentable');

            $table->foreign('order_id')->references('id')->on('orders');
        });

        Schema::create('custom_comments', function (Blueprint $table) {
            $table->id();
            $table->text('comment');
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
        Schema::dropIfExists('commentables');
        Schema::dropIfExists('custom_comments');
    }
};
