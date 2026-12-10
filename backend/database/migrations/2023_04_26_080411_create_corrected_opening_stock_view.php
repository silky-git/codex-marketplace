<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
            CREATE VIEW document_corrected_opening_stock AS
            SELECT
            di.item_id,
            IFNULL(f.incoming_quantity, 0) AS incoming_quantity,
            IFNULL(second.outgoing_quantity, 0) AS outgoing_quantity,
            IFNULL((incoming_quantity + (inventory_items.opening_stock_value - outgoing_quantity)), 0) AS 'inventory_stock_should_be',
            IFNULL(inventory_items.opening_stock, 0) AS 'actual_stock',
            inventory_items.opening_stock_value,
            di.warehouse_id
            FROM inventory_document_items AS di
            LEFT JOIN (
            SELECT ddi.item_id, IFNULL(SUM(ddi.quantity), 0) AS incoming_quantity
            FROM document_items AS ddi
            WHERE ddi.type='bill' OR ddi.type='credit-note'
            GROUP BY ddi.item_id
            ) AS f ON di.item_id=f.item_id
            LEFT JOIN (
            SELECT dis.item_id, IFNULL(SUM(dis.quantity), 0) AS outgoing_quantity
            FROM document_items AS dis
            WHERE dis.type='invoice' OR dis.type='debit-note' OR dis.type='pos-order'
            GROUP BY dis.item_id
            ) AS second ON di.item_id=second.item_id
            LEFT JOIN inventory_items ON di.item_id=inventory_items.item_id AND di.warehouse_id=inventory_items.warehouse_id
            WHERE f.incoming_quantity + (inventory_items.opening_stock_value - second.outgoing_quantity) != 0
            GROUP BY di.item_id, inventory_items.opening_stock, di.warehouse_id, outgoing_quantity, incoming_quantity, inventory_items.opening_stock_value
            ORDER BY di.item_id DESC;
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("DROP VIEW IF EXISTS document_corrected_opening_stock;");
    }
};
