<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePickListItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pick_list_items', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->foreignId('company_id');
            $table->foreignId('pick_list_id');

            $table->foreignId('item_id');
            $table->string('name')->nullable();
            $table->string('description')->nullable();
            $table->string('image_url')->nullable();
            $table->string('code')->nullable();
            $table->string('note')->nullable();

            $table->enum('status',['un_picked','picked','partially_picked','issue'])->default('un_picked');

            $table->string('quantity')->nullable();
            $table->string('picked_quantity')->nullable();
            $table->string('location')->nullable();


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
        Schema::dropIfExists('pick_list_items');
    }
}
