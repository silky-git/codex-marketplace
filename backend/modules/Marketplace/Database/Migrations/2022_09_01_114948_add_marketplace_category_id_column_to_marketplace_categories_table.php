<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddMarketplaceCategoryIdColumnToMarketplaceCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('marketplace_categories', function (Blueprint $table) {
            $table->foreignId('marketplace_category_id')->nullable()->after('image')->constrained();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('marketplace_categories', function (Blueprint $table) {
            $table->dropConstrainedForeignId('marketplace_category_id');
        });
    }
}
