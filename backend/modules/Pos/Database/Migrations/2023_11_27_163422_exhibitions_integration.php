<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ExhibitionsIntegration extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exhibitions_integration', function (Blueprint $table) {
            $table->id(); // Creates an auto-incremental primary key 'id'
            $table->dateTime('log_datetime');
            $table->foreignId('company_id');
            $table->foreignId('user_id');
            $table->text('payload');
            $table->timestamps(); // Creates 'created_at' and 'updated_at' columns
            $table->softDeletes(); // Creates 'deleted_at' column for soft deletes

            // Add any additional indexes or constraints if necessary
            $table->index('log_datetime');
            $table->index('company_id');
            $table->index('user_id');
        });


        if (Schema::hasTable('items')) {
            Schema::table('items', function (Blueprint $table) {
                $table->string('tariffCode', 195)->nullable();
                $table->string('tariffCodeDescriptionArabic', 195)->nullable();
                $table->double("customsDuty")->nullable();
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
        // Drop the table
        Schema::dropIfExists('exhibitions_integration');

        if (Schema::hasTable('items')) {
            Schema::table('items', function (Blueprint $table) {
                $table->dropColumn('tariffCode');
                $table->dropColumn('tariffCodeDescriptionArabic');
                $table->dropColumn('customsDuty');
            });
        }
    }
}
