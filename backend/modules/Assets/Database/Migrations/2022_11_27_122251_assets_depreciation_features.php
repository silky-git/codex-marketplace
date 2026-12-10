<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AssetsDepreciationFeatures extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assets_assets', function (Blueprint $table) {
            $table->integer('useful_life')->nullable()->after('bill_id');
            $table->string('depreciation_method')->nullable()->after('useful_life');
            $table->string('period')->nullable()->after('depreciation_method');
            $table->date('in_service_date')->nullable()->after('period');
            $table->string('salvage_value')->default(0)->nullable()->after('in_service_date');
            $table->string('period_duration')->nullable()->after('salvage_value');
            $table->string('depreciation_value')->default(0)->nullable()->after('period_duration');
            $table->integer('depreciation_percentage')->default(0)->nullable()->after('depreciation_value');
            $table->date('depreciation_end_date')->nullable()->after('depreciation_percentage');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
