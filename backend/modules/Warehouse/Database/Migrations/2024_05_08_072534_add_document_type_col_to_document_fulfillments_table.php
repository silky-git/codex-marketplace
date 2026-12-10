<?php

use App\Models\Document\Document;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddDocumentTypeColToDocumentFulfillmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('document_fulfillments', function (Blueprint $table) {
            $table->string('document_type')->after('document_id');
        });

        // Set default value after table creation
        $defaultDocument = get_class(new Document());
        DB::table('document_fulfillments')->update(['document_type' => $defaultDocument]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('document_fulfillments', function (Blueprint $table) {
            $table->dropColumn('document_type');
        });
    }
}
