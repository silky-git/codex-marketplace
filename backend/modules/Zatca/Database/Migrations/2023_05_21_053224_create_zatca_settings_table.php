<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateZatcaSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('zatca_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('company_id');
            $table->string('otp');
            $table->string('emailAddress');
            $table->string('commonName');
            $table->string('organizationName')->nullable();
            $table->string('organizationalUnitName')->nullable();
            $table->string('taxNumber');
            $table->string('registeredAddress');
            $table->string('street_name');
            $table->string('building_number');
            $table->string('city_sub_division');
            $table->string('city');
            $table->string('country')->default('SA');
            $table->string('plot_identification');
            $table->string('businessCategory')->nullable();
            $table->string('egsSerialNumber')->nullable();
            $table->string('postal_number');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('zatca_settings');
    }
}
