<?php

namespace App\Networks\Twitter\Api\Controllers;

use App\Http\Controllers\Controller;
use App\Managers\BaseAccountManager;
use App\Networks\Twitter\Api\Requests\TwitterAccountEnableOtpRequest;
use App\Networks\Twitter\Api\Requests\TwitterAccountGetOtpRequest;
use App\Networks\Twitter\Models\TwitterAccount;

class TwitterAccountsController extends Controller
{
    public function enableOtp(TwitterAccountEnableOtpRequest $twitterAccountEnableOtpRequest)
    {
        $code = app(BaseAccountManager::class)->enableOtp(
            TwitterAccount::find($twitterAccountEnableOtpRequest->get('twitter_account_id')),
            $twitterAccountEnableOtpRequest->get('secret')
        );

        return response()->json(['data' => ['code' => $code]]);
    }

    public function getOtp(TwitterAccountGetOtpRequest $twitterAccountGetOtpRequest)
    {
        $code = app(BaseAccountManager::class)->getOtp(
            TwitterAccount::find($twitterAccountGetOtpRequest->get('twitter_account_id'))
        );

        return response()->json(['data' => ['code' => $code]]);
    }
}
