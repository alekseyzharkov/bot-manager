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
        Schema::create('orders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedSmallInteger('service_id');
            $table->foreign('service_id')->references('id')->on('services');

            $table->unsignedSmallInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');

            $table->enum('status', [
                'in_processing',
                'completed',
                'canceled',
            ]);

            $table->string('url');

            $table->unsignedBigInteger('price');

            $table->unsignedBigInteger('quantity');
            $table->unsignedBigInteger('current_quantity');

            $table->enum('cancel_reason', ['vast_service', 'admin'])->nullable();


            $table->string('promotable_type');
            $table->unsignedBigInteger('promotable_id');
            $table->index(['promotable_type', 'promotable_id']);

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
        Schema::dropIfExists('orders');
    }
};
