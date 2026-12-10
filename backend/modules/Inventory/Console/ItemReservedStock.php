<?php

namespace Modules\Inventory\Console;


use App\Models\Auth\User;
use App\Models\Module\Module;
use App\Models\Common\Company;
use Illuminate\Console\Command;
use App\Models\Common\Item;
use Illuminate\Support\Facades\DB;
use Modules\Inventory\Notifications\ItemReservedStock as Notification;

class ItemReservedStock extends Command
{
     /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:item_reserved_stock';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "notify warehouse's users when inventory item quantity more than the stock level but there is reserved stock";

    /**
     * Create a new command instance.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        // Disable model cache
        config(['laravel-model-caching.enabled' => false]);

        // Get all companies
        $company_ids = Module::withoutGlobalScopes()->alias('inventory')->enabled()->pluck('company_id');

        foreach ($company_ids as $company_id) {
            $company = Company::find($company_id);
          
            if (null === $company) {
                continue;
            }

            // Set company
            $company->makeCurrent();

            $this->remind($company);
        }

        Company::forgetCurrent();
   }

    protected function remind($company)
    {
        $items = Item::cursor();
        foreach ($items as $item) {
            $inventory_items = $item->inventory()->where('reserved_stock_reminder', 0)->get();

            if(empty($inventory_items)) {
                continue;
            }

            foreach ($inventory_items as $inventory_item) {
                if ($inventory_item->opening_stock == 0 && $inventory_item->reserved_stock != 0) {
                    try {
                        $warehouseUsersIds = DB::table('user_warehouse')->where('warehouse_id',$inventory_item->warehouse_id)->pluck('user_id');
                        $users             =  User::whereIn('id',$warehouseUsersIds)->get();

                            foreach($users as $user){
                                if (!$user->can('read-notifications')) {
                                    continue;
                                }

                                $reads = $user->Notifications;

                                $dublicate = false;

                                foreach ($reads as $read) {
                                    $data = $read->getAttribute('data');

                                    if (isset($data['inventory_item_ids']) == false) {
                                        continue;
                                    }

                                    if ($data['inventory_item_id'] == $inventory_item->id) {
                                        $dublicate = true;
                                    }
                                }

                                if ($dublicate == true) {
                                    continue;
                                }
                                $user->notify(new Notification($inventory_item));
                            }

                            $inventory_item->reserved_stock_reminder = 1;
                            $inventory_item->save();

                    } catch (\Throwable $e) {
                        $this->error($e->getMessage());

                        report($e);
                    }
                }
            }
        }
    }
}
