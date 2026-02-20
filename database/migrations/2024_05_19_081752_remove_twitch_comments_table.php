<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Managers\CustomCommentManager;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use App\Enums\ServiceType;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('twitch_actions', function (Blueprint $table) {
            $table->unsignedBigInteger('comment_id')->nullable()->after('should_comment');
            $table->string('comment_type')->nullable()->after('should_comment');
        });

        DB::table('twitch_comments')
            ->orderBy('id')
            ->each(function ($item) {
                $customComment = app(CustomCommentManager::class)->create(
                    $item->comment,
                    Order::find($item->order_id)
                );
                DB::table('twitch_actions')
                    ->where('twitch_comment_id', $item->id)
                    ->update([
                        'comment_type' => 'custom_comment',
                        'comment_id' => $customComment->id,
                    ]);
            });

        Schema::table('twitch_actions', function (Blueprint $table) {
            $table->dropForeign('twitch_actions_twitch_comment_id_foreign');
            $table->dropColumn('twitch_comment_id');
        });

        Schema::dropIfExists('twitch_comments');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('twitch_comments', function (Blueprint $table) {
            $table->id();
            $table->text('comment');

            $table->unsignedBigInteger('order_id');
            $table->foreign('order_id')->references('id')->on('orders');

            $table->timestamps();
        });

        Schema::table('twitch_actions', function (Blueprint $table) {
            $table->unsignedBigInteger('twitch_comment_id')->after('should_comment')->nullable();
            $table->foreign('twitch_comment_id')->references('id')->on('twitch_comments');
        });

        Order::query()
            ->whereHas('service', function (Builder $query) {
                $query->where('type', ServiceType::twitchComments);
            })
            ->each(function ($order) {
                $order->comments()->each(function ($orderComment) use ($order) {
                    $twitchCommentId = DB::table('twitch_comments')
                        ->insertGetId([
                            'comment' => $orderComment->comment,
                            'order_id' => $order->id,
                            'created_at' => $order->created_at,
                            'updated_at' => $order->created_at,
                        ]);
                    DB::table('twitch_actions')
                        ->where('comment_id', $orderComment->id)
                        ->update([
                            'twitch_comment_id' => $twitchCommentId
                        ]);
                });
            });

        Schema::table('twitch_actions', function (Blueprint $table) {
            $table->dropColumn('comment_type');
            $table->dropColumn('comment_id');
        });
    }
};
