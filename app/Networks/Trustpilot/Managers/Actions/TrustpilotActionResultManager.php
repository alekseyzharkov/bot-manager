<?php

namespace App\Networks\Trustpilot\Managers\Actions;

use App\Models\AbstractAction;
use App\Networks\Trustpilot\Enums\TrustpilotReviewCheckStatus;
use App\Networks\Trustpilot\Models\TrustpilotAction;
use App\Networks\Trustpilot\Models\TrustpilotActionResult;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class TrustpilotActionResultManager
{
    private const MAX_REVIEW_RETRIES_QUANTITY = 3;

    public function firstOrCreate(
        AbstractAction|TrustpilotAction $trustpilotAction,
        string $checkUrl
    ): TrustpilotActionResult {
        /** @var TrustpilotActionResult $trustpilotActionResult */
        $trustpilotActionResult = $trustpilotAction->result()->first();
        if ($trustpilotActionResult) {
            return $trustpilotActionResult;
        }

        return $trustpilotAction->result()->create([
            'trustpilot_review_url' => $checkUrl,
        ]);
    }

    public function checkableResultsBuilder(): Builder
    {
        $sub = DB::table('trustpilot_action_results')
            ->select([
                DB::raw('count(*) as tries_quantity'),
                'trustpilot_actions.comment_id as comment_id',
            ])
            ->join(
                'trustpilot_actions',
                'trustpilot_actions.id',
                '=',
                'trustpilot_action_results.trustpilot_action_id'
            )
            ->groupBy('comment_id');

        return TrustpilotActionResult::query()
            ->select([
                'trustpilot_action_results.id as id',
                'trustpilot_reviews.tries_quantity as tries_quantity',
            ])
            ->join(
                'trustpilot_actions',
                'trustpilot_actions.id',
                '=',
                'trustpilot_action_results.trustpilot_action_id'
            )
            ->leftJoinSub(
                $sub,
                'trustpilot_reviews',
                'trustpilot_reviews.comment_id',
                '=',
                'trustpilot_actions.comment_id'
            )
            ->whereHas('trustpilotAction.orders', function (Builder $query) {
                $query
                    ->where('completed_at', '>', now()->subMonth())
                    ->where('completed_at', '<', now()->subDay());
            })
            ->whereNotIn('check_status', TrustpilotReviewCheckStatus::uncheckable())
            ->having('tries_quantity', '<', self::MAX_REVIEW_RETRIES_QUANTITY);
    }

    public function setCheckingStatus(TrustpilotActionResult $trustpilotActionResult): void
    {
        $this->saveStatus($trustpilotActionResult, TrustpilotReviewCheckStatus::checking);
    }

    public function setErrorStatus(TrustpilotActionResult $trustpilotActionResult): void
    {
        $this->saveStatus($trustpilotActionResult, TrustpilotReviewCheckStatus::error);
    }

    public function saveStatus(
        TrustpilotActionResult $trustpilotActionResult,
        TrustpilotReviewCheckStatus $status
    ): void {
        $trustpilotActionResult->checked_at = now();
        $trustpilotActionResult->check_status = $status;
        $trustpilotActionResult->save();
    }
}
