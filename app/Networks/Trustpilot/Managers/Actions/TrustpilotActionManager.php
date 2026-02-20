<?php

namespace App\Networks\Trustpilot\Managers\Actions;

use App\Managers\Actions\DefaultActionTypeManager;
use App\Models\AbstractAccount;
use App\Models\Order;
use App\Models\ScoredReview;
use App\Networks\Trustpilot\Managers\ActionErrors\TrustpilotActionErrorHandler;
use App\Networks\Trustpilot\Models\TrustpilotAccount;
use App\Networks\Trustpilot\Models\TrustpilotAction;

class TrustpilotActionManager extends DefaultActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 1;
    protected const ERROR_HANDLE_MANAGER = TrustpilotActionErrorHandler::class;

    public function create(
        AbstractAccount|TrustpilotAccount $trustpilotAccount,
        Order $order,
        ScoredReview $review
    ): TrustpilotAction {
        $trustpilotAction = new TrustpilotAction();
        $trustpilotAction->account()->associate($trustpilotAccount);
        $trustpilotAction->promotable()->associate($order->promotable);
        $trustpilotAction->comment()->associate($review);
        $trustpilotAction->save();
        $trustpilotAction->orders()->attach($order);

        return $trustpilotAction;
    }
}
