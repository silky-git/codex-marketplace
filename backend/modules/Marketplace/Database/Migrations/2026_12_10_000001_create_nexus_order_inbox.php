<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('nexus_network_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('company_id');
            $table->string('order_id', 100);
            $table->string('rfq_ref', 100);
            $table->string('sku', 100);
            $table->string('unit', 32);
            $table->unsignedBigInteger('quantity');
            $table->unsignedBigInteger('price_halalas');
            $table->unsignedBigInteger('dispatched')->default(0);
            $table->unsignedBigInteger('received')->default(0);
            $table->unsignedBigInteger('released')->default(0);
            $table->timestamps();
            $table->primary(['company_id','order_id']);
        });
        Schema::create('nexus_inbox_events', function (Blueprint $table) {
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('sequence');
            $table->string('digest', 64);
            $table->primary(['company_id','sequence']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('nexus_inbox_events');
        Schema::dropIfExists('nexus_network_orders');
    }
};
