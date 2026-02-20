<?php

use App\Models\AbstractAccount;
use App\Models\BrowserProfile;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('browser_profiles', function (Blueprint $table) {
            $table->unsignedBigInteger('proxy_id')->nullable()->after('interest_type');
            $table->foreign('proxy_id')->references('id')->on('proxies');
        });

        BrowserProfile::query()
            ->eachById(function (BrowserProfile $profile) {
                $proxyId = $this->getProxyId($profile);
                $profile->update([
                    'proxy_id' => $proxyId,
                ]);
            });

        Schema::dropIfExists('proxiables');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('proxiables', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('proxy_id');
            $table->morphs('proxiable');

            $table->foreign('proxy_id')->references('id')->on('proxies');
        });

        BrowserProfile::query()
            ->eachById(function (BrowserProfile $profile) {
                if ($account = $profile->googleAccount) {
                    $this->setId($account, 'google_account', $profile->proxy_id);
                }

                if ($account = $profile->kickAccount) {
                    $this->setId($account, 'kick_account', $profile->proxy_id);
                }

                if ($account = $profile->yappyAccount) {
                    $this->setId($account, 'yappy_account', $profile->proxy_id);
                }
            });

        Schema::table('browser_profiles', function (Blueprint $table) {
            $table->dropForeign('browser_profiles_proxy_id_foreign');
            $table->dropColumn('proxy_id');
        });
    }

    private function getProxyId(BrowserProfile $profile): ?int
    {
        if ($account = $profile->googleAccount) {
            return $this->getId($account, 'google_account');
        }

        if ($account = $profile->kickAccount) {
            return $this->getId($account, 'kick_account');
        }

        if ($account = $profile->yappyAccount) {
            return $this->getId($account, 'yappy_account');
        }

        return null;
    }

    private function getId(AbstractAccount $account, string $accountType)
    {
        return DB::table('proxiables')
            ->where('proxiable_type', $accountType)
            ->where('proxiable_id', $account->id)
            ->get('proxy_id')
            ->first()
            ->proxy_id;
    }

    private function setId(AbstractAccount $account, string $accountType, int $proxyId)
    {
        DB::table('proxiables')->insert([
            'proxy_id' => $proxyId,
            'proxiable_type' => $accountType,
            'proxiable_id' => $account->id,
        ]);
    }
};
