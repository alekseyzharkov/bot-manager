<?php

namespace App\Networks\Telegram\Managers\Actions;

use App\Enums\AccountStatus;
use App\Managers\Actions\DefaultAccountActionTypeManager;
use App\Managers\BrowserProfileManager;
use App\Models\AndroidAccount;
use App\Networks\Telegram\Enums\TelegramPurpose;
use App\Networks\Telegram\Managers\Persons\TelegramAccountManager;
use App\Networks\Telegram\Models\TelegramAccount;
use Carbon\Carbon;

class TelegramAccountAuthenticationManager extends DefaultAccountActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 999;
    private const MAX_ACCOUNTS_PER_ANDROID = 100;

    public function create(string $phoneNumber, string $password, TelegramPurpose $purpose): ?TelegramAccount
    {
        $browserProfile = app(BrowserProfileManager::class)->getFreeForAccountType('telegramAccount');
        $androidAccount = $this->getAndroidAccount();
        if (!$browserProfile || !$androidAccount) {
            return null;
        }

        return app(TelegramAccountManager::class)->create(
            $browserProfile,
            $androidAccount,
            $phoneNumber,
            $password,
            $purpose
        );
    }

    protected function workerJobPlannedAt(?int $counter = null): Carbon
    {
        return now();
    }

    private function getAndroidAccount(): ?AndroidAccount
    {
        /** @var AndroidAccount $androidAccount */
        $androidAccount = AndroidAccount::query()
            ->where('status', AccountStatus::active)
            ->withCount('telegramAccounts')
            ->having('telegram_accounts_count', '<', self::MAX_ACCOUNTS_PER_ANDROID)
            ->orderByDesc('telegram_accounts_count')
            ->first();

        return $androidAccount;
    }
}
