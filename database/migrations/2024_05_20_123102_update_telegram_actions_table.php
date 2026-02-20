<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use App\Enums\ServiceType;
use App\Enums\OrderStatus;
use Illuminate\Support\Facades\DB;
use App\Managers\CustomCommentManager;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('telegram_actions', function (Blueprint $table) {
            $table->unsignedBigInteger('comment_id')->nullable()->after('should_comment');
            $table->string('comment_type')->nullable()->after('should_comment');
        });

        Order::query()
            ->whereHas('service', function (Builder $query) {
                $query->whereIn('type', [
                    ServiceType::telegramComments,
                ]);
            })
            ->whereIn('status', [
                OrderStatus::inProcess,
                OrderStatus::pending,
                OrderStatus::error,
                OrderStatus::onHold,
            ])
            ->each(function ($order) {
                $order->actions()->each(function ($orderAction) use ($order) {
                    $actionCommentText = json_decode($orderAction->options)->comment;
                    $orderAction->comment()->associate(
                        app(CustomCommentManager::class)->create($actionCommentText, $order)
                    );
                    $orderAction->save();
                });
            });

        Schema::table('telegram_actions', function (Blueprint $table) {
            $table->dropColumn('options');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('telegram_actions', function (Blueprint $table) {
            $table->json('options')->after('should_comment')->nullable();
        });

        Order::query()
            ->whereHas('service', function (Builder $query) {
                $query->whereIn('type', [
                    ServiceType::telegramComments,
                ]);
            })
            ->whereIn('status', [
                OrderStatus::inProcess,
                OrderStatus::pending,
                OrderStatus::error,
                OrderStatus::onHold,
            ])
            ->each(function ($order) {
                $order->actions()->each(function ($orderAction) use ($order) {
                    $actionComment = $orderAction->comment->comment;
                    DB::table('telegram_actions')
                        ->where('id', $orderAction->id)
                        ->update([
                            'options' => json_encode(['comment' => $actionComment]),
                        ]);
                });
            });

        Schema::table('telegram_actions', function (Blueprint $table) {
            $table->dropColumn('comment_type');
            $table->dropColumn('comment_id');
        });
    }
};
