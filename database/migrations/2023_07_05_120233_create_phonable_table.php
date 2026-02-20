<?php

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
        Schema::create('phonables', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('phone_number_id');
            $table->morphs('phonable');

            $table->foreign('phone_number_id')->references('id')->on('phone_numbers');
        });

        DB::table('google_account_phone_number')
            ->orderBy('phone_number_id')
            ->each(function ($item) {
                DB::table('phonables')
                    ->insert([
                        'phone_number_id' => $item->phone_number_id,
                        'phonable_type' => 'google_account',
                        'phonable_id' => $item->google_account_id,
                    ]);
            });

        Schema::dropIfExists('google_account_phone_number');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('google_account_phone_number', function (Blueprint $table) {
            $table->unsignedBigInteger('google_account_id');
            $table->unsignedBigInteger('phone_number_id');

            $table->foreign('google_account_id')->references('id')->on('google_accounts');
            $table->foreign('phone_number_id')->references('id')->on('phone_numbers');
        });

        DB::table('phonables')
            ->orderBy('phone_number_id')
            ->each(function ($item) {
                DB::table('google_account_phone_number')
                    ->insert([
                        'phone_number_id' => $item->phone_number_id,
                        'google_account_id' => $item->phonable_id,
                    ]);
            });

        Schema::dropIfExists('phonables');
    }
};
