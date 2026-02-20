<?php

namespace App\Networks\Kick\Api\Controllers;

use App\Http\Controllers\Controller;
use App\Managers\BaseAccountManager;
use App\Networks\Kick\Api\Requests\KickAccountEnableOtpRequest;
use App\Networks\Kick\Api\Requests\KickAccountGetOtpRequest;
use App\Networks\Kick\Models\KickAccount;

class KickAccountsController extends Controller
{
    public function enableOtp(KickAccountEnableOtpRequest $kickAccountEnableOtpRequest)
    {
        $code = app(BaseAccountManager::class)->enableOtp(
            KickAccount::find($kickAccountEnableOtpRequest->get('kick_account_id')),
            $kickAccountEnableOtpRequest->get('secret')
        );

        return response()->json(['data' => ['code' => $code]]);
    }

    public function getOtp(KickAccountGetOtpRequest $kickAccountGetOtpRequest)
    {
        $code = app(BaseAccountManager::class)->getOtp(
            KickAccount::find($kickAccountGetOtpRequest->get('kick_account_id'))
        );

        return response()->json(['data' => ['code' => $code]]);
    }
}
