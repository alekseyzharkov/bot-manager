<?php

use App\Enums\CountryCode;
use App\Enums\Gender;
use App\Managers\Persons\PersonGenerator;
use App\Networks\Yappy\Managers\Persons\YappyPerson;
use App\Networks\Yappy\Models\YappyAccount;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
        Schema::table('yappy_accounts', function (Blueprint $table) {
            $table->string('first_name')->after('id')->nullable();
            $table->string('last_name')->after('id')->nullable();
            $table->date('date_of_birth')->after('id')->nullable();
            $table->string('gender')->after('id')->nullable();
        });

        YappyAccount::query()
            ->whereNull('date_of_birth')
            ->eachById(function (YappyAccount $account) {
                $person = new YappyPerson(
                    app(PersonGenerator::class)->getPerson(CountryCode::ru, Gender::male)
                );
                $account->update([
                    'first_name' => $person->person->firstName,
                    'last_name' => $person->person->lastName,
                    'gender' => Gender::male,
                    'date_of_birth' => $person->person->dateOfBirth,
                ]);
            });

        Schema::table('yappy_accounts', function (Blueprint $table) {
            $table->string('first_name')->nullable(false)->change();
            $table->string('last_name')->nullable(false)->change();
            $table->date('date_of_birth')->nullable(false)->change();
            $table->string('gender')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('yappy_accounts', function (Blueprint $table) {
            $table->dropColumn('first_name');
            $table->dropColumn('last_name');
            $table->dropColumn('date_of_birth');
            $table->dropColumn('gender');
        });
    }
};
