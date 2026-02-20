<?php

use App\Enums\OrderStatus;
use App\Enums\ServiceType;
use App\Models\Order;
use App\Models\ScoredReview;
use App\Networks\Trustpilot\Models\TrustpilotAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
        Schema::table('trustpilot_actions', function (Blueprint $table) {
            $table->unsignedBigInteger('comment_id')->nullable()->after('id');
            $table->string('comment_type')->nullable()->after('id');
        });

        Order::query()
            ->whereHas('service', function (Builder $query) {
                $query->whereIn('type', [
                    ServiceType::trustpilotReviews,
                ]);
            })
            ->whereIn('status', [
                OrderStatus::inProcess,
                OrderStatus::pending,
                OrderStatus::error,
                OrderStatus::onHold,
            ])
            ->each(function ($order) {
                $order->actions()->each(function (TrustpilotAction $orderAction) use ($order) {
                    $trustpilotReview = ScoredReview::find($orderAction->trustpilot_review_id);
                    $orderAction->comment()->associate($trustpilotReview);
                    $orderAction->save();

                    $trustpilotReview->orders()->attach($order);
                });
            });

        Schema::table('trustpilot_actions', function (Blueprint $table) {
            $table->dropForeign('trustpilot_actions_trustpilot_review_id_foreign');
            $table->dropColumn('trustpilot_review_id');
        });

        Schema::table('trustpilot_reviews', function (Blueprint $table) {
            $table->dropForeign('trustpilot_reviews_order_id_foreign');
            $table->dropColumn('order_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('trustpilot_reviews', function (Blueprint $table) {
            $table->unsignedBigInteger('order_id')->nullable();
            $table->foreign('order_id', 'trustpilot_reviews_order_id_foreign')->references('id')->on('orders');
        });

        Schema::table('trustpilot_actions', function (Blueprint $table) {
            $table->unsignedBigInteger('trustpilot_review_id')->after('id')->nullable();

            $table->foreign('trustpilot_review_id')->references('id')->on('trustpilot_reviews');
        });

        Order::query()
            ->whereHas('service', function (Builder $query) {
                $query->whereIn('type', [
                    ServiceType::trustpilotReviews,
                ]);
            })
            ->whereIn('status', [
                OrderStatus::inProcess,
                OrderStatus::pending,
                OrderStatus::error,
                OrderStatus::onHold,
            ])
            ->each(function ($order) {
                $order->comments()->each(function ($orderComment) use ($order) {
                    $orderComment->update(['order_id' => $order->id]);
                    DB::table('trustpilot_actions')
                        ->where('comment_id', $orderComment->id)
                        ->update([
                            'trustpilot_review_id' => $orderComment->id
                        ]);
                });
            });

        Schema::table('trustpilot_actions', function (Blueprint $table) {
            $table->dropColumn('comment_type');
            $table->dropColumn('comment_id');
        });
    }
};
