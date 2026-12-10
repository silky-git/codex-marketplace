<?php

namespace Database\Seeds;

use App\Models\Common\Contact;
use App\Models\Common\Item;
use App\Models\Document\Document;
use Illuminate\Database\Seeder;
use Modules\Inventory\Models\Warehouse;
use Illuminate\Support\Facades\App;
use Modules\Inventory\Models\InventoryItemBatch;

class RegisterGlobalSearchData extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $client = App::make('elasticsearch');

        $this->indexItems($client);
        $this->indexWarehouses($client);
        $this->indexContacts('vendor', $client);
        $this->indexContacts('customer', $client);
        $this->indexDocuments($client);
    }

    private function indexItems($client)
    {
        $items = Item::withoutGlobalScope('App\Scopes\Company')->with('inventory.batch')->get();

        $items->each(
            function ($item) use ($client) {


                $batchIds = $item->inventory()->withoutGlobalScope('App\Scopes\Company')->whereNotNull('batch_id')->with('batch')->pluck('batch_id');
                $batchesNumbers = InventoryItemBatch::withoutGlobalScope('App\Scopes\Company')->find($batchIds)->pluck('number')->implode(' ');

                $content = $item->name . ' ' . $item->sku . ' ' . $batchesNumbers;

                $params = [
                    'index' => $item->company_id,
                    'body' => [
                        'id' => $item->id,
                        'title' => $item->name,
                        'module' => 'item',
                        'content' => $content,
                    ]
                ];

                $client->index($params);
            }
        );
    }

    private function indexWarehouses($client)
    {
        $warehouses = Warehouse::withoutGlobalScopes(['App\Scopes\Company', 'users'])->get();

        $warehouses->each(function ($warehouse) use ($client) {
            $content = $warehouse->name . ' ' . $warehouse->phone . ' ' . $warehouse->email;

            $params = [
                'index' => $warehouse->company_id,
                'body' => [
                    'id' => $warehouse->id,
                    'title' => $warehouse->name,
                    'module' => 'warehouse',
                    'content' => $content,
                ]
            ];

            $client->index($params);
        });
    }

    private function indexContacts($type, $client)
    {
        $contacts = Contact::withoutGlobalScope('App\Scopes\Company')->where('type', $type)->get();

        $contacts->each(function ($contact) use ($client, $type) {
            $content = $contact->name . ' ' . $contact->phone . ' ' . $contact->email;

            $params = [
                'index' => $contact->company_id,
                'body' => [
                    'id' => $contact->id,
                    'title' => $contact->name,
                    'module' => $type,
                    'content' => $content,
                ]
            ];

            $client->index($params);
        });
    }

    private function indexDocuments($client)
    {
        $documents = Document::withoutGlobalScope('App\Scopes\Company')->get();

        $documents->each(function ($document) use ($client) {
            $content = $document->document_number . ' ' . $document->order_number . ' ' . $document->status . ' ' . $document->type . ' ' . $document->contact_name . ' ' . $document->contact_email . ' ' . $document->contact_phone;

            $params = [
                'index' => $document->company_id,
                'body' => [
                    'id' => $document->id,
                    'title' => $document->document_number,
                    'module' => $document->type,
                    'content' => $content,
                ]
            ];

            $client->index($params);
        });
    }
}
