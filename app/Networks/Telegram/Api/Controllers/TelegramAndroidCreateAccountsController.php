<?php

namespace App\Networks\Telegram\Api\Controllers;

use App\Enums\AccountStatus;
use App\Enums\WorkerJobStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\SuccessResource;
use App\Networks\Telegram\Api\Requests\TelegramAndroidCreateAccountsRequest;
use App\Networks\Telegram\Api\Requests\TelegramAndroidSetCodeRequest;
use App\Networks\Telegram\Api\Resources\TelegramAuthorizingAccountResource;
use App\Networks\Telegram\Enums\TelegramPurpose;
use App\Networks\Telegram\Managers\Actions\TelegramAccountAuthenticationManager;
use App\Networks\Telegram\Managers\Actions\TelegramAndroidAuthenticationManager;
use App\Networks\Telegram\Models\TelegramAccount;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TelegramAndroidCreateAccountsController extends Controller
{
    public function create(TelegramAndroidCreateAccountsRequest $request): SuccessResource
    {
        $newAccounts = $request->input('accounts');
        foreach ($newAccounts as $newAccount) {
            if (TelegramAccount::query()->where('phone_number', $newAccount['phone_number'])->exists()) {
                continue;
            }

            $telegramAccount = app(TelegramAccountAuthenticationManager::class)->create(
                phoneNumber: $newAccount['phone_number'],
                password: $newAccount['password'] ?? "",
                purpose: TelegramPurpose::basic,
            );

            if ($telegramAccount) {
                app(TelegramAndroidAuthenticationManager::class)->createAuthenticationAction($telegramAccount);
            }
        }

        return new SuccessResource([]);
    }

    public function authorizing(): AnonymousResourceCollection
    {
        $accounts = TelegramAccount::query()
            ->where('android_status', AccountStatus::authorizing)
            ->whereHas('androidAuthenticationActions', function (Builder $query) {
                $query->whereHas('workerJob', function (Builder $query) {
                    $query->where('status', WorkerJobStatus::inProcess);
                });
            })
            ->get();

        return TelegramAuthorizingAccountResource::collection($accounts);
    }

    public function setCode(TelegramAndroidSetCodeRequest $request): SuccessResource
    {
        $telegramAccount = TelegramAccount::find($request->input('account_id'));

        $manager = app(TelegramAndroidAuthenticationManager::class);
        $action = $manager->accountAuthenticationAction($telegramAccount);

        $manager->saveCode($action, $request->input('code'));

        return new SuccessResource([]);
    }
}
