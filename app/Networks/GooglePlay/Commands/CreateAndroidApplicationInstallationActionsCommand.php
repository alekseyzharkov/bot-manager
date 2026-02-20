<?php

namespace App\Networks\GooglePlay\Commands;

use App\Networks\GooglePlay\Managers\Actions\AndroidApplicationInstallManager;
use Illuminate\Console\Command;

class CreateAndroidApplicationInstallationActionsCommand extends Command
{
    protected $signature = 'android-applications:create
                        {quantity : Quantity of accounts}
                        {application_id : application ID}';

    protected $description = 'Create jobs install android app';

    public function handle(): void
    {
        $quantity = $this->argument('quantity');
        $applicationId = $this->argument('application_id');

        app(AndroidApplicationInstallManager::class)->generateForApplicationId($quantity, $applicationId);
    }
}
