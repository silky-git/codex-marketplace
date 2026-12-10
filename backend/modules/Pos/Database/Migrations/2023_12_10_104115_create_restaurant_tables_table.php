<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRestaurantTablesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('restaurant_tables', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->integer('company_id')->nullable()->unsigned();
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');


            $table->foreignId('floor_id')->constrained('restaurant_floors')->onDelete('cascade');

            $table->string('customer_name')->nullable();

            $table->string('code')->nullable();

            $table->integer('no_of_chair')->nullable();

            $table->boolean('enabled')->default(1);

            $table->date('reservation_date')->nullable();
            $table->time('reservation_time')->nullable();

            $table->integer('status')->nullable();


            //code unqie by company_id and code
            $table->unique(['company_id', 'code'], 'company_id_code_unique')->where('deleted_at', '=', null);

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
        Schema::dropIfExists('restaurant_tables');
    }
}
