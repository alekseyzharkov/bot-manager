<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('services', function (Blueprint $table) {
            $table->smallIncrements('id');
            $table->enum('type', [
                'youtube_subscribers',
                'youtube_views',
                'youtube_likes',
                'youtube_dislikes',
            ]);
            $table->unsignedBigInteger('min_quantity');
            $table->unsignedBigInteger('max_quantity');
            $table->string('name');
            $table->unsignedBigInteger('price');
            $table->boolean('is_enabled');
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
        Schema::dropIfExists('services');
    }
};
