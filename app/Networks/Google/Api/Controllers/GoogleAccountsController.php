<?php

namespace App\Networks\Google\Api\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\SuccessResource;
use App\Managers\BaseAccountManager;
use App\Networks\Google\Api\Requests\GoogleAccountEnableOtpRequest;
use App\Networks\Google\Api\Requests\GoogleAccountGetOtpRequest;
use App\Networks\Google\Api\Requests\GoogleAccountPhoneAddedRequest;
use App\Networks\Google\Managers\Persons\GoogleAccountManager;
use App\Networks\Google\Models\GoogleAccount;
use Illuminate\Http\Resources\Json\JsonResource;

class GoogleAccountsController extends Controller
{
    public function enableOtp(GoogleAccountEnableOtpRequest $googleAccountEnableOtpRequest)
    {
        $code = app(BaseAccountManager::class)->enableOtp(
            GoogleAccount::find($googleAccountEnableOtpRequest->get('google_account_id')),
            $googleAccountEnableOtpRequest->get('secret')
        );

        return response()->json(['data' => ['code' => $code]]);
    }

    public function getOtp(GoogleAccountGetOtpRequest $googleAccountGetOtpRequest)
    {
        $code = app(BaseAccountManager::class)->getOtp(
            GoogleAccount::find($googleAccountGetOtpRequest->get('google_account_id'))
        );

        return response()->json(['data' => ['code' => $code]]);
    }

    public function phoneAdded(GoogleAccountPhoneAddedRequest $request): JsonResource
    {
        app(GoogleAccountManager::class)->phoneAdded(
            GoogleAccount::find($request->get('google_account_id')),
            $request->get('validated_phone_number')
        );

        return new SuccessResource([]);
    }
}
