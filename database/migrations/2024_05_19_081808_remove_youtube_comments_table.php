<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Managers\CustomCommentManager;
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
        Schema::table('youtube_actions', function (Blueprint $table) {
            $table->unsignedBigInteger('comment_id')->nullable()->after('should_comment');
            $table->string('comment_type')->nullable()->after('should_comment');
        });

        DB::table('youtube_comments')
            ->orderBy('id')
            ->each(function ($item) {
                $customComment = app(CustomCommentManager::class)->create(
                    $item->comment,
                    Order::find($item->order_id)
                );
                DB::table('youtube_actions')
                    ->where('youtube_comment_id', $item->id)
                    ->update([
                        'comment_type' => 'custom_comment',
                        'comment_id' => $customComment->id,
                    ]);
            });

        Schema::table('youtube_actions', function (Blueprint $table) {
            $table->dropForeign('youtube_actions_youtube_comment_id_foreign');
            $table->dropColumn('youtube_comment_id');
        });

        Schema::dropIfExists('youtube_comments');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('youtube_comments', function (Blueprint $table) {
            $table->id();
            $table->text('comment');

            $table->unsignedBigInteger('order_id');
            $table->foreign('order_id')->references('id')->on('orders');

            $table->timestamps();
        });

        Schema::table('youtube_actions', function (Blueprint $table) {
            $table->unsignedBigInteger('youtube_comment_id')->after('should_comment')->nullable();
            $table->foreign('youtube_comment_id')->references('id')->on('youtube_comments');
        });

        Order::query()
            ->whereHas('service', function (Builder $query) {
                $query->where('type', ServiceType::youtubeComments);
            })
            ->each(function ($order) {
                $order->comments()->each(function ($orderComment) use ($order) {
                    $youtubeCommentId = DB::table('youtube_comments')
                        ->insertGetId([
                            'comment' => $orderComment->comment,
                            'order_id' => $order->id,
                            'created_at' => $order->created_at,
                            'updated_at' => $order->created_at,
                        ]);
                    DB::table('youtube_actions')
                        ->where('comment_id', $orderComment->id)
                        ->update([
                            'youtube_comment_id' => $youtubeCommentId
                        ]);
                });
            });

        Schema::table('youtube_actions', function (Blueprint $table) {
            $table->dropColumn('comment_type');
            $table->dropColumn('comment_id');
        });
    }
};
