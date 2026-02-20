<?php

namespace App\Networks\Telegram\Web\Controllers;

use App\Enums\AccountStatus;
use App\Enums\WorkerJobStatus;
use App\Http\Controllers\Controller;
use App\Managers\WorkerJobsManager;
use App\Models\WorkerJob;
use App\Networks\Telegram\Api\Requests\AddTelegramAccountRequest;
use App\Networks\Telegram\Enums\TelegramAccountType;
use App\Networks\Telegram\Enums\TelegramPurpose;
use App\Networks\Telegram\Managers\Actions\TelegramAccountAuthenticationManager;
use App\Networks\Telegram\Managers\Actions\TelegramAndroidAuthenticationManager;
use App\Networks\Telegram\Managers\Actions\TelegramAuthenticationCodeActionManager;
use App\Networks\Telegram\Managers\Actions\TelegramWebAuthenticationManager;
use App\Networks\Telegram\Managers\Persons\TelegramAccountManager;
use App\Networks\Telegram\Models\TelegramAccount;
use App\Networks\Telegram\Models\TelegramAccountAuthenticationAction;
use App\Networks\Telegram\Models\TelegramAndroidAuthenticationAction;
use Illuminate\Http\RedirectResponse;

class TelegramAccountsController extends Controller
{
    public function create(AddTelegramAccountRequest $request)
    {
        switch (true) {
            case $request->get('add_account'):
                return $this->createAccount($request);

            case $request->get('add_code'):
                return $this->setCode($request);

            case $request->get('cancel_code'):
                return $this->cancelCode($request);

            case $request->get('create_authenticate_action'):
                return $this->createAuthenticationAction($request);

            case $request->get('create_android_authenticate_action'):
                return $this->createAndroidAuthenticationAction($request);

            case $request->get('set_premium'):
                return $this->setPremium($request);

            case $request->get('set_standard'):
                return $this->setStandard($request);

            case $request->get('change_custom_id'):
                return $this->changeCustomId($request);

            case $request->get('set_purpose'):
                return $this->setPurpose($request);

            case $request->get('ban_account'):
                return $this->banAccount($request);
        }

        $actions = WorkerJob::query()
            ->whereIn('status', WorkerJobStatus::open())
            ->whereHasMorph('action', [
                TelegramAccountAuthenticationAction::class,
                TelegramAndroidAuthenticationAction::class,
            ])
            ->with('action.account')
            ->get()
            ->toArray();

        $accounts = TelegramAccount::whereNotIn('status', [
            AccountStatus::banned,
        ])->get()->toArray();

        return view('telegram', compact('actions', 'accounts'));
    }

    private function createAccount(AddTelegramAccountRequest $request): RedirectResponse
    {
        app(TelegramAccountAuthenticationManager::class)->create(
            $request->get('phone_number'),
            $request->get('password'),
            TelegramPurpose::tryFrom($request->get('purpose')) ?? TelegramPurpose::basic
        );

        return redirect()->route('telegram');
    }

    private function setCode(AddTelegramAccountRequest $request): RedirectResponse
    {
        $code = $request->get('authentication_code');
        $actionId = $request->get('action_id');
        $account = TelegramAccount::find($request->get('account_id'));

        if ($account->status == AccountStatus::authorizing) {
            app(TelegramAccountAuthenticationManager::class)->saveCode(
                TelegramAccountAuthenticationAction::find($actionId),
                $code
            );
        }

        if ($account->android_status == AccountStatus::authorizing) {
            app(TelegramAndroidAuthenticationManager::class)->saveCode(
                TelegramAndroidAuthenticationAction::find($actionId),
                $code
            );
        }

        return redirect()->route('telegram');
    }

    private function cancelCode(AddTelegramAccountRequest $request): RedirectResponse
    {
        $telegramAccount = TelegramAccount::find($request->get('account_id'));

        if ($telegramAccount->status == AccountStatus::authorizing) {
            $action = TelegramAccountAuthenticationAction::find($request->get('action_id'));

            app(WorkerJobsManager::class)->cancelMany(
                app(TelegramAuthenticationCodeActionManager::class)->authenticationCodeWorkerJobIds($telegramAccount)
            );

            app(TelegramAccountManager::class)->setUnauthorized($telegramAccount);
        }

        if ($telegramAccount->android_status == AccountStatus::authorizing) {
            $action = TelegramAndroidAuthenticationAction::find($request->get('action_id'));

            app(TelegramAccountManager::class)->setAndroidUnauthorized($telegramAccount);
        }

        if ($action ?? false) {
            app(WorkerJobsManager::class)->cancelMany([$action->workerJob->id]);
        }

        return redirect()->route('telegram');
    }

    private function createAuthenticationAction(AddTelegramAccountRequest $request): RedirectResponse
    {
        $account = TelegramAccount::find($request->get('account_id'));
        app(TelegramWebAuthenticationManager::class)->createAuthenticationAction($account);

        return redirect()->route('telegram');
    }

    private function createAndroidAuthenticationAction(AddTelegramAccountRequest $request): RedirectResponse
    {
        $account = TelegramAccount::find($request->get('account_id'));
        app(TelegramAndroidAuthenticationManager::class)->createAuthenticationAction($account);

        return redirect()->route('telegram');
    }

    private function setPremium(AddTelegramAccountRequest $request): RedirectResponse
    {
        app(TelegramAccountManager::class)->setType(
            TelegramAccount::find($request->get('account_id')),
            TelegramAccountType::premium
        );

        return redirect()->route('telegram');
    }

    private function setStandard(AddTelegramAccountRequest $request): RedirectResponse
    {
        app(TelegramAccountManager::class)->setType(
            TelegramAccount::find($request->get('account_id')),
            TelegramAccountType::standard
        );

        return redirect()->route('telegram');
    }

    private function changeCustomId(AddTelegramAccountRequest $request): RedirectResponse
    {
        TelegramAccount::find($request->get('account_id'))->update([
            'custom_id' => $request->get('custom_id'),
        ]);

        return redirect()->route('telegram');
    }

    private function setPurpose(AddTelegramAccountRequest $request): RedirectResponse
    {
        app(TelegramAccountManager::class)->setPurpose(
            TelegramAccount::find($request->get('account_id')),
            TelegramPurpose::from($request->get('purpose'))
        );

        return redirect()->route('telegram');
    }

    private function banAccount(AddTelegramAccountRequest $request): RedirectResponse
    {
        app(TelegramAccountManager::class)->ban(
            TelegramAccount::find($request->get('account_id'))
        );

        return redirect()->route('telegram');
    }
}
