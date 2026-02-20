<?php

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
        Schema::table('services', function (Blueprint $table) {
            $table->boolean('is_refillable')->after('is_enabled')->nullable();
            $table->integer('sufficient_quantity_percent')->after('is_refillable')->nullable();
            $table->integer('max_missing_quantity')
                ->after('sufficient_quantity_percent')
                ->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('is_refillable');
            $table->dropColumn('sufficient_quantity_percent');
            $table->dropColumn('max_missing_quantity');
        });
    }
};
