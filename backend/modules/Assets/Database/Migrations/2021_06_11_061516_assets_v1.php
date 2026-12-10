<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AssetsV1 extends Migration
{
    public function up()
    {
        Schema::create('assets_assets', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('company_id');
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedInteger('category_id')->nullable();
            $table->string('serial_number')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('company_id');
            $table->index('category_id');
        });

        Schema::create('assets_allotments', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('company_id');
            $table->foreignId('asset_id');
            $table->foreignId('employee_id');
            $table->string('employee_name');
            $table->date('given_date');
            $table->date('return_date')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('company_id');
            $table->index('asset_id');
            $table->index('employee_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('assets_assets');
        Schema::dropIfExists('assets_allotments');
    }
}
