<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Enums\OrderStatus;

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
            $table->dateTime('completed_at')->nullable()->after('promotable_id');
        });

        DB::table('orders')
            ->where('status', OrderStatus::completed)
            ->update(['completed_at' => DB::raw('updated_at')]);

        Schema::create('kick_channel_followers_check_actions', function (Blueprint $table) {
            $table->id();
            $table->boolean('should_check_counter');

            $table->morphs('promotable', 'kick_followers_check_promotable_type_promotable_index');

            $table->unsignedBigInteger('kick_account_id');
            $table->foreign('kick_account_id', 'kick_followers_check_promotable')
                ->references('id')->on('kick_accounts');
        });

        Schema::create('order_refills', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('quantity');
            $table->unsignedBigInteger('current_quantity')->nullable();
            $table->string('status');

            $table->unsignedBigInteger('order_id');
            $table->foreign('order_id')->references('id')->on('orders');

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
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('completed_at');
        });

        Schema::dropIfExists('kick_channel_followers_check_actions');
        Schema::dropIfExists('order_refills');
    }
};
