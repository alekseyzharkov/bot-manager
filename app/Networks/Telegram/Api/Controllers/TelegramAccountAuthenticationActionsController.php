<?php

namespace App\Networks\Telegram\Api\Controllers;

use App\Enums\AccountStatus;
use App\Http\Controllers\Controller;
use App\Networks\Telegram\Api\Requests\TelegramAuthenticationActionRequest;
use App\Networks\Telegram\Api\Resources\TelegramAuthenticationCodeResource;
use App\Networks\Telegram\Managers\Actions\TelegramAuthenticationCodeActionManager;
use App\Networks\Telegram\Models\TelegramAccountAuthenticationAction;

class TelegramAccountAuthenticationActionsController extends Controller
{
    public function code(TelegramAuthenticationActionRequest $request)
    {
        $authenticationAction = TelegramAccountAuthenticationAction::find($request->get('action_id'));
        $telegramAccount = $authenticationAction->account;
        $authenticationCodeManager = app(TelegramAuthenticationCodeActionManager::class);

        if (
            !$authenticationCodeManager->authenticationCodeAction($telegramAccount)
            && $telegramAccount->status == AccountStatus::authorizing
        ) {
            $authenticationCodeManager->createAuthenticationCodeAction($telegramAccount);
        }

        return new TelegramAuthenticationCodeResource($authenticationAction);
    }
}
