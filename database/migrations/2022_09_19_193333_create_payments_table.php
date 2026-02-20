<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('user_id');
            $table->enum('type', ['order', 'cancel_order']);
            $table->enum('transaction_type', ['credit', 'debit']);
            $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('amount');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('order_id')->references('id')->on('orders');
        });
    }

    public function down()
    {
        Schema::dropIfExists('payments');
    }
};
