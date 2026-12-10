<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddReservationStatusEstimatedWaitingTimeColmsToRestaurantTableReservationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('restaurant_table_reservations', function (Blueprint $table) {
            $table->integer('estimated_waiting_time')->after('customer_phone')->nullable()->comment('the value should be in minutes like : 15');
            $table->string('status')->after('estimated_waiting_time')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('restaurant_table_reservations', function (Blueprint $table) {
            $table->dropColumn('estimated_waiting_time');
            $table->dropColumn('status');
        });
    }
}
