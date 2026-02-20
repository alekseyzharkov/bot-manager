<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Enums\CountryCode;
use App\Enums\ProxyCategory;
use App\Enums\ProxyProvider;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('proxies', function (Blueprint $table) {
            $table->string('category')->after('id')->nullable();
            $table->string('provider')->after('status')->nullable();
        });

        DB::table('proxies')
            ->update([
                'provider' => ProxyProvider::mobileProxy->value,
            ]);

        DB::table('proxies')
            ->where('country_code', CountryCode::en->value)
            ->update([
                'category' => ProxyCategory::mobileForeign->value,
            ]);

        DB::table('proxies')
            ->where('country_code', CountryCode::ru->value)
            ->update([
                'category' => ProxyCategory::mobileRussian->value,
            ]);

        Schema::table('proxies', function (Blueprint $table) {
            $table->dropColumn('geoid_changed_at');
            $table->dropColumn('mobile_proxy_id');
            $table->dropColumn('country_code');
            $table->string('category')->nullable(false)->change();
            $table->string('provider')->nullable(false)->change();
        });

        Schema::dropIfExists('browser_profile_proxy');

        Schema::table('worker_jobs', function (Blueprint $table) {
            $table->string('proxy_category')->after('proxy_id')->nullable();
        });

        DB::table('worker_jobs')
            ->whereIn(
                'proxy_id',
                DB::table('proxies')->where('category', ProxyCategory::mobileRussian->value)->pluck('id')->all()
            )
            ->update(['proxy_category' => ProxyCategory::mobileRussian->value]);

        DB::table('worker_jobs')
            ->whereIn(
                'proxy_id',
                DB::table('proxies')->where('category', ProxyCategory::mobileForeign->value)->pluck('id')->all()
            )
            ->update(['proxy_category' => ProxyCategory::mobileForeign->value]);

        Schema::table('worker_jobs', function (Blueprint $table) {
            $table->string('proxy_category')->nullable(false)->change();
            $table->dropForeign('worker_jobs_proxy_id_foreign');
            $table->dropColumn('proxy_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('proxies', function (Blueprint $table) {
            $table->unsignedBigInteger('mobile_proxy_id')->after('id')->nullable();
            $table->dateTime('geoid_changed_at')->after('id')->nullable();
            $table->string('country_code')->after('id')->nullable();
        });

        DB::table('proxies')
            ->where('category', ProxyCategory::mobileForeign->value)
            ->update([
                'country_code' => CountryCode::en->value,
            ]);

        DB::table('proxies')
            ->where('category', ProxyCategory::mobileRussian->value)
            ->update([
                'country_code' => CountryCode::ru->value,
            ]);

        Schema::table('proxies', function (Blueprint $table) {
            $table->dropColumn('category');
            $table->dropColumn('provider');
            $table->string('country_code')->nullable(false)->change();
        });

        Schema::create('browser_profile_proxy', function (Blueprint $table) {
            $table->unsignedBigInteger('proxy_id');
            $table->unsignedBigInteger('browser_profile_id');

            $table->foreign('proxy_id')->references('id')->on('proxies');
            $table->foreign('browser_profile_id')->references('id')->on('browser_profiles');
        });

        Schema::table('worker_jobs', function (Blueprint $table) {
            $table->unsignedBigInteger('proxy_id')->after('status')->nullable();
        });

        DB::table('worker_jobs')
            ->where(
                'proxy_category',
                ProxyCategory::mobileRussian->value
            )
            ->update([
                'proxy_id' => DB::table('proxies')
                    ->where('country_code', CountryCode::ru)
                    ->first()
                    ->id
            ]);

        DB::table('worker_jobs')
            ->where(
                'proxy_category',
                ProxyCategory::mobileForeign->value
            )
            ->update([
                'proxy_id' => DB::table('proxies')
                    ->where('country_code', CountryCode::en)
                    ->first()
                    ->id
            ]);

        Schema::table('worker_jobs', function (Blueprint $table) {
            $table->unsignedBigInteger('proxy_id')->nullable(false)->change();
            $table->dropColumn('proxy_category');

            $table->foreign('proxy_id')->references('id')->on('proxies');
        });
    }
};
