<?php

namespace App\Networks\Trustpilot\Managers\Actions;

use App\Exceptions\Handler;
use App\Networks\Trustpilot\Clients\TrustpilotHttpClient;
use App\Networks\Trustpilot\Enums\TrustpilotReviewCheckStatus;
use App\Networks\Trustpilot\Models\TrustpilotActionResult;
use GuzzleHttp\RedirectMiddleware;
use Illuminate\Http\Client\Response;
use Throwable;

class TrustpilotHttpClientManager
{
    public function checkReviewIsPosted(
        TrustpilotActionResult $actionResult,
        bool $useProxy = false
    ): TrustpilotReviewCheckStatus {
        $manager = app(TrustpilotHttpClient::class);
        if ($useProxy) {
            $manager->setProxy($actionResult->trustpilotAction->workerJob->proxy);
        }

        try {
            $response = $manager->getResponse($actionResult->trustpilot_review_url);
        } catch (Throwable $exception) {
            app(Handler::class)->report($exception);

            return TrustpilotReviewCheckStatus::unknown;
        }

        if ($this->wasRedirected($response)) {
            return TrustpilotReviewCheckStatus::invalidUrl;
        }

        switch ($response->status()) {
            case 200:
                return TrustpilotReviewCheckStatus::posted;

            case 404:
                return TrustpilotReviewCheckStatus::closed;

            default:
                return TrustpilotReviewCheckStatus::unknown;
        }
    }

    private function wasRedirected(Response $response): bool
    {
        return !($response->header(RedirectMiddleware::HISTORY_HEADER) == '');
    }
}
