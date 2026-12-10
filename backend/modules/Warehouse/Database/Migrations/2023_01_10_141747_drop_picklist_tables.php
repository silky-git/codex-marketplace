<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class DropPicklistTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('pick_lists');
        Schema::dropIfExists('pick_list_items');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('pick_lists', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('company_id')->index();
            $table->foreignId('warehouse_id')->index();

            $table->text('name')->nullable();

            $table->enum('type', ['reservation', 'check_list', 'sale_order']);
            $table->enum('status', ['open', 'closed'])->default('open');

            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('closed_at')->nullable();

            $table->foreignId('assigned_user')->index()->nullable();

            $table->integer('pickable_id')->nullable();
            $table->string('pickable_type')->nullable();

            $table->foreignId('created_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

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

            $table->enum('status', ['un_picked', 'picked', 'partially_picked', 'issue'])->default('un_picked');

            $table->string('quantity')->nullable();
            $table->string('picked_quantity')->nullable();
            $table->string('location')->nullable();


            $table->softDeletes();
            $table->timestamps();
        });
    }
}
