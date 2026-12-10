<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBinLocationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bin_locations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('company_id')->index();
            $table->foreignId('warehouse_id')->index();
            $table->foreignId('shelve_id')->index()->nullable();

            $table->string('code')->unique();
            $table->boolean('is_active')->default(1);
            $table->decimal('length');
            $table->decimal('width');
            $table->decimal('height');


            $table->string('created_from')->nullable();
            $table->string('created_by')->nullable();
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
        Schema::dropIfExists('warehouse_bins');
    }
}
