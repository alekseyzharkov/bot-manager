<?php

namespace App\Networks\GooglePlay\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\GooglePlay\Models\AndroidApplication;

class GooglePlayApplicationManager extends GooglePlayManager implements PromotableManagerContract
{
    public function getPromotable(string $url): AndroidApplication
    {
        return $this->setUrl($url)->googlePlayApplication();
    }

    private function googlePlayApplication(): AndroidApplication
    {
        $androidApplication = AndroidApplication::where(['name' => $this->googlePlayApplication])->first();
        if ($androidApplication) {
            return $androidApplication;
        }

        $androidApplication = new AndroidApplication();
        $androidApplication->name = $this->googlePlayApplication;
        $androidApplication->save();

        return $androidApplication;
    }
}
