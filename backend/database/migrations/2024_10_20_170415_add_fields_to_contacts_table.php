<?php 

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToContactsTable extends Migration
{
    public function up()
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('car_brand')->nullable(); // Car Brand
            $table->string('car_plate_number')->nullable(); // Car Plate Number
            $table->integer('number_of_persons')->unsigned()->nullable(); // Number of persons in car
        });
    }

    public function down()
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn(['car_brand', 'car_plate_number', 'number_of_persons']);
        });
    }
}
