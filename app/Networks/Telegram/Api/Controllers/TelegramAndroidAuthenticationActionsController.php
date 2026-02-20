<?php

namespace App\Networks\Telegram\Api\Controllers;

use App\Http\Controllers\Controller;
use App\Networks\Telegram\Api\Requests\TelegramAuthenticationActionRequest;
use App\Networks\Telegram\Api\Resources\TelegramAuthenticationCodeResource;
use App\Networks\Telegram\Models\TelegramAndroidAuthenticationAction;

class TelegramAndroidAuthenticationActionsController extends Controller
{
    public function code(TelegramAuthenticationActionRequest $request)
    {
        return new TelegramAuthenticationCodeResource(
            TelegramAndroidAuthenticationAction::find($request->get('action_id'))
        );
    }
}
