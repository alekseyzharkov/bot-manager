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
        Schema::create('orderables', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->morphs('orderable');

            $table->foreign('order_id')->references('id')->on('orders');
        });

        DB::table('kick_action_order')
            ->orderBy('order_id')
            ->each(function ($item) {
                DB::table('orderables')->insert([
                    'order_id' => $item->order_id,
                    'orderable_type' => 'kick_action',
                    'orderable_id' => $item->kick_action_id,
                ]);
            });

        DB::table('order_youtube_action')
            ->orderBy('order_id')
            ->each(function ($item) {
                DB::table('orderables')->insert([
                    'order_id' => $item->order_id,
                    'orderable_type' => 'youtube_action',
                    'orderable_id' => $item->youtube_action_id,
                ]);
            });

        Schema::dropIfExists('kick_action_order');
        Schema::dropIfExists('order_youtube_action');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('kick_action_order', function (Blueprint $table) {
            $table->unsignedBigInteger('order_id');
            $table->foreign('order_id')->references('id')->on('orders');

            $table->unsignedBigInteger('kick_action_id');
            $table->foreign('kick_action_id')->references('id')->on('kick_actions');
        });

        Schema::create('order_youtube_action', function (Blueprint $table) {
            $table->unsignedBigInteger('order_id');
            $table->foreign('order_id')->references('id')->on('orders');

            $table->unsignedBigInteger('youtube_action_id');
            $table->foreign('youtube_action_id')->references('id')->on('youtube_actions');
        });

        DB::table('orderables')
            ->orderBy('order_id')
            ->each(function ($item) {
                switch ($item->orderable_type) {
                    case 'youtube_action':
                        DB::table('order_youtube_action')->insert([
                            'order_id' => $item->order_id,
                            'youtube_action_id' => $item->orderable_id,
                        ]);
                        break;
                    case 'kick_action':
                        DB::table('kick_action_order')->insert([
                            'order_id' => $item->order_id,
                            'kick_action_id' => $item->orderable_id,
                        ]);
                        break;
                }
            });

        Schema::dropIfExists('orderables');
    }
};
