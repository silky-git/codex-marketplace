<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateZatcaSettingKeysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('zatca_setting_keys', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('company_id');
            $table->text('cnf');
            $table->text('private_key');
            $table->text('public_key');
            $table->text('csr');
            $table->text('cert_production')->nullable();
            $table->text('secret_production')->nullable();
            $table->text('csid_id_production')->nullable();
            $table->text('cert_compliance');
            $table->text('secret_compliance');
            $table->text('csid_id_compliance');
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
        Schema::dropIfExists('zatca_setting_keys');
    }
}
