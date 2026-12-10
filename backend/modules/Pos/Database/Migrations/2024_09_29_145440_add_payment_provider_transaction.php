<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPaymentProviderTransaction extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // add  field payment_provider to transactions table check if table exists and field not exists after mada_callback
        if (Schema::hasTable('transactions') && !Schema::hasColumn('transactions', 'payment_provider')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->string('payment_provider')->nullable()->comment("web:name|nami,digialpay,neoleap,nearpay")->after('mada_callback');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        
        if (Schema::hasTable('transactions') && Schema::hasColumn('transactions', 'payment_provider')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->dropColumn('payment_provider');
            });
        }

    }
}
