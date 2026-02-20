<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use App\Enums\ServiceType;
use App\Enums\OrderStatus;
use App\Managers\CustomCommentManager;
use App\Models\PositiveComment;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('positive_comments', function (Blueprint $table) {
            $table->id();
            $table->text('comment');
        });

        Schema::table('kick_actions', function (Blueprint $table) {
            $table->unsignedBigInteger('comment_id')->nullable()->after('should_comment');
            $table->string('comment_type')->nullable()->after('should_comment');
        });

        $stream = null;
        if (file_exists(resource_path('/kick/comments/positive.txt'))) {
            $stream = fopen(resource_path('/kick/comments/positive.txt'), "r+");
        }
        if ($stream) {
            while ($line = fgets($stream)) {
                $comment = trim($line);
                DB::table('positive_comments')
                    ->insert([
                        'comment' => $comment,
                    ]);
            }

            Order::query()
                ->whereHas('service', function (Builder $query) {
                    $query->whereIn('type', [
                        ServiceType::kickPositiveComments,
                        ServiceType::kickComments,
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
                        switch ($order->service->type) {
                            case ServiceType::kickPositiveComments:
                                $orderAction->comment()->associate(
                                    PositiveComment::query()->firstWhere('comment', $actionCommentText)
                                );
                                break;
                            case ServiceType::kickComments:
                                $orderAction->comment()->associate(
                                    app(CustomCommentManager::class)->create($actionCommentText, $order)
                                );
                                break;
                        }
                        $orderAction->save();
                    });
                });
        }

        Schema::table('kick_actions', function (Blueprint $table) {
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
        Schema::table('kick_actions', function (Blueprint $table) {
            $table->json('options')->after('should_comment')->nullable();
        });

        Order::query()
            ->whereHas('service', function (Builder $query) {
                $query->whereIn('type', [
                    ServiceType::kickPositiveComments,
                    ServiceType::kickComments,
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
                    DB::table('kick_actions')
                        ->where('id', $orderAction->id)
                        ->update([
                            'options' => json_encode(['comment' => $actionComment]),
                        ]);
                });
            });

        Schema::table('kick_actions', function (Blueprint $table) {
            $table->dropColumn('comment_type');
            $table->dropColumn('comment_id');
        });

        Schema::dropIfExists('positive_comments');
    }
};
