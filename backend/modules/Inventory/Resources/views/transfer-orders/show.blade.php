<x-layouts.admin>
    <x-slot name="title">
        {{ $transfer_order->transfer_order }}
    </x-slot>

    <x-slot name="status">
        <span class="px-2.5 py-1 ltr:ml-2 rtl:mr-2 text-xs font-medium rounded-xl bg-status-partial">
            {{ trans('inventory::transferorders.' . $transfer_order->status) }}
        </span>
    </x-slot>

    <x-slot name="buttons">
        <x-link href="{{ route('inventory.transfer-orders.create') }}" kind="custom" class="{{ theme_btn_primary() }}">
            {{ trans('general.title.new', ['type' => trans_choice('inventory::general.transfer_orders', 1)]) }}
        </x-link>

        <x-dropdown id="dropdown-actions">
            <x-slot name="trigger">
                <span class="material-icons">more_horiz</span>
            </x-slot>

            <x-dropdown.link href="{{ route('inventory.transfer-orders.edit', $transfer_order->id) }}">
                {{ trans('general.edit') }}
            </x-dropdown.link>

            <x-dropdown.link href="{{ route('inventory.transfer-orders.print', $transfer_order->id) }}" target="_blank">
                {{ trans('general.print') }}
            </x-dropdown.link>

            <x-dropdown.link href="{{ route('inventory.transfer-orders.download', $transfer_order->id) }}"
                class="">
                {{ trans('general.download_pdf') }}
            </x-dropdown.link>

            <x-delete-link :model="$transfer_order" route="inventory.transfer-orders.destroy" :text="trans_choice('inventory::general.transfer_orders', 1)" />
        </x-dropdown>
    </x-slot>

    <x-slot name="content">
        <div class="flex flex-col lg:flex-row my-10 lg:space-x-24 rtl:space-x-reverse space-y-12 lg:space-y-0">
            <div class="w-full lg:w-5/12 space-y-12">
                <div class="border-b pb-4" x-data="{ create: null }">
                    <button class="relative w-full text-left cursor-pointer"
                        x-on:click="create !== 1 ? create = 1 : create = null">
                        <span class="font-medium">{{ trans('general.create') }}</span>

                        <div class="text-black-400 text-sm">
                            {{ trans('general.date') . ':' }}
                            <x-date date="{{ $transfer_order->created_at }}" />
                            {{ Date::parse($transfer_order->created_at)->format('H:i') }}
                        </div>

                        <span class="material-icons absolute right-0 top-0 transition-all transform"
                            x-bind:class="create === 1 ? 'rotate-180' : ''">expand_more</span>
                    </button>

                    <div class="relative overflow-hidden transition-all max-h-0 duration-700" style=""
                        x-ref="container1"
                        x-bind:style="create == 1 ? 'max-height: ' + $refs.container1.scrollHeight + 'px' : ''">
                        <div class="flex my-3 space-x-2 rtl:space-x-reverse">
                            <a href="{{ route('inventory.transfer-orders.edit', $transfer_order->id) }}"
                                class="px-3 py-1.5 mb-3 sm:mt-2 sm:mb-0 bg-gray-100 hover:bg-gray-200 rounded-xl text-purple text-xs font-bold leading-6">{{ trans('general.edit') }}</a>
                        </div>
                    </div>
                </div>

                <div class="border-b pb-4" x-data="{ ready: null }">
                    <button class="relative w-full text-left cursor-pointer"
                        x-on:click="ready !== 1 ? ready = 1 : ready = null">
                        <span class="font-medium">
                            {{ trans('inventory::transferorders.ready_to_transfer') }}
                        </span>

                        <div class="text-black-400 text-sm">
                            {{ trans('general.date') . ':' }}

                            @if (isset($transfer_order->ready->created_at))
                                <x-date date="{{ $transfer_order->ready->created_at }}" />

                                {{ Date::parse($transfer_order->ready->created_at)->format('H:i') }}
                            @elseif (
                                !isset($transfer_order->ready->created_at) &&
                                    ($transfer_order->status == 'ready' ||
                                        $transfer_order->status == 'in_transfer' ||
                                        $transfer_order->status == 'transferred'))
                                <x-date
                                    date="{{ $transfer_order->histories[count($transfer_order->histories) - 1]->created_at }}" />

                                {{ Date::parse($transfer_order->histories[count($transfer_order->histories) - 1]->created_at)->format('H:i') }}
                            @endif
                        </div>

                        <span class="material-icons absolute right-0 top-0 transition-all transform"
                            x-bind:class="ready === 1 ? 'rotate-180' : ''">expand_more</span>
                    </button>

                    <div class="relative overflow-hidden transition-all max-h-0 duration-700" style=""
                        x-ref="container1"
                        x-bind:style="ready == 1 ? 'max-height: ' + $refs.container1.scrollHeight + 'px' : ''">
                        <div class="flex my-3 space-x-2 rtl:space-x-reverse">
                            @if ($transfer_order->status != 'draft')
                                <a href="{{ route('inventory.transfer-orders.ready', $transfer_order->id) }}"
                                    class="px-3 py-1.5 mb-3 sm:mt-2 sm:mb-0 bg-gray-100 hover:bg-gray-200 rounded-xl text-purple text-xs font-bold leading-6 disabled">
                                    {{ trans('inventory::transferorders.ready') }}
                                </a>
                            @else
                                <a href="{{ route('inventory.transfer-orders.ready', $transfer_order->id) }}"
                                    class="px-3 py-1.5 mb-3 sm:mt-2 sm:mb-0 bg-gray-100 hover:bg-gray-200 rounded-xl text-purple text-xs font-bold leading-6">
                                    {{ trans('inventory::transferorders.ready') }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="border-b pb-4" x-data="{ intransfer: null }">
                    <button class="relative w-full text-left cursor-pointer"
                        x-on:click="intransfer !== 1 ? intransfer = 1 : intransfer = null">
                        <span class="font-medium">
                            {{ trans('inventory::transferorders.in_transfer') }}
                        </span>

                        <div class="text-black-400 text-sm">
                            {{ trans('general.date') . ':' }}

                            @if (isset($transfer_order->in_transfer->created_at))
                                <x-date date="{{ $transfer_order->in_transfer->created_at }}" />

                                {{ Date::parse($transfer_order->in_transfer->created_at)->format('H:i') }}
                            @elseif (
                                !isset($transfer_order->in_transfer->created_at) &&
                                    ($transfer_order->status == 'in_transfer' || $transfer_order->status == 'transferred'))
                                <x-date
                                    date="{{ $transfer_order->histories[count($transfer_order->histories) - 1]->created_at }}" />

                                {{ Date::parse($transfer_order->histories[count($transfer_order->histories) - 1]->created_at)->format('H:i') }}
                            @endif
                        </div>

                        <span class="material-icons absolute right-0 top-0 transition-all transform"
                            x-bind:class="intransfer === 1 ? 'rotate-180' : ''">expand_more</span>
                    </button>

                    <div class="relative overflow-hidden transition-all max-h-0 duration-700" style=""
                        x-ref="container1"
                        x-bind:style="intransfer == 1 ? 'max-height: ' + $refs.container1.scrollHeight + 'px' : ''">
                        <div class="flex my-3 space-x-2 rtl:space-x-reverse">
                            @if ($transfer_order->status == 'in_transfer' || $transfer_order->status == 'transferred')
                                <a href="{{ route('inventory.transfer-orders.in-transfer', $transfer_order->id) }}"
                                    class="px-3 py-1.5 mb-3 sm:mt-2 sm:mb-0 bg-gray-100 hover:bg-gray-200 rounded-xl text-purple text-xs font-bold leading-6 disabled">
                                    {{ trans('inventory::transferorders.in_transfer') }}
                                </a>
                            @else
                                <a href="{{ route('inventory.transfer-orders.in-transfer', $transfer_order->id) }}"
                                    class="px-3 py-1.5 mb-3 sm:mt-2 sm:mb-0 bg-gray-100 hover:bg-gray-200 rounded-xl text-purple text-xs font-bold leading-6">
                                    {{ trans('inventory::transferorders.in_transfer') }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="border-b pb-4" x-data="{ transferred: null }">
                    <button class="relative w-full text-left cursor-pointer"
                        x-on:click="transferred !== 1 ? transferred = 1 : transferred = null">
                        <span class="font-medium">
                            {{ trans('inventory::transferorders.transferred') }}
                        </span>

                        <div class="text-black-400 text-sm">
                            {{ trans('general.date') . ':' }}

                            @if (isset($transfer_order->transferred->created_at))
                                <x-date date="{{ $transfer_order->transferred->created_at }}" />

                                {{ Date::parse($transfer_order->transferred->created_at)->format('H:i') }}
                            @endif
                        </div>

                        <span class="material-icons absolute right-0 top-0 transition-all transform"
                            x-bind:class="transferred === 1 ? 'rotate-180' : ''">expand_more</span>
                    </button>

                    <div class="relative overflow-hidden transition-all max-h-0 duration-700" style=""
                        x-ref="container1"
                        x-bind:style="transferred == 1 ? 'max-height: ' + $refs.container1.scrollHeight + 'px' : ''">
                        <div class="flex my-3 space-x-2 rtl:space-x-reverse">
                            @if ($transfer_order->status == 'transferred')
                                <a href="{{ route('inventory.transfer-orders.transferred', $transfer_order->id) }}"
                                    class="px-3 py-1.5 mb-3 sm:mt-2 sm:mb-0 bg-gray-100 hover:bg-gray-200 rounded-xl text-purple text-xs font-bold leading-6 disabled">
                                    {{ trans('inventory::transferorders.transferred') }}
                                </a>
                            @else
                                <a href="{{ route('inventory.transfer-orders.transferred', $transfer_order->id) }}"
                                    class="px-3 py-1.5 mb-3 sm:mt-2 sm:mb-0 bg-gray-100 hover:bg-gray-200 rounded-xl text-purple text-xs font-bold leading-6">
                                    {{ trans('inventory::transferorders.transferred') }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="border-b pb-4" x-data="{ transferred: null }">
                    @can('create-warehouse-fulfillment')
                        <x-show.accordion type="fulfillment">
                            <x-slot name="head">
                                <x-show.accordion.head title="{{ trans_choice('warehouse::fulfillments.name', 2) }}"
                                    description="{{ trans('warehouse::fulfillments.descriptions.sales_order_widget') }}" />
                            </x-slot>

                            <x-slot name="body">
                                @if (sale_order_fulfillment_count($transfer_order->id) == 0)
                                    <div class="mt-8">
                                        <x-tabs active="direct-fulfillment">
                                            <x-slot name="navs">
                                                <x-tabs.nav id="direct-fulfillment"
                                                    name="{{ trans('warehouse::fulfillments.components.direct_fulfillment') }}"
                                                    active
                                                    class="relative px-8 text-sm text-black text-left pb-2 cursor-pointer transition-all border-b tabs-link" />
                                                {{-- <x-tabs.nav id="pick-pack-ship-fulfillment"
                                                    name="{{ trans('warehouse::fulfillments.components.pps_option') }}"
                                                    class="relative px-8 text-sm text-black text-left pb-2 cursor-pointer transition-all border-b tabs-link" /> --}}
                                            </x-slot>

                                            <x-slot name="content">
                                                <x-tabs.tab id="direct-fulfillment">
                                                    <div class="mt-5 relative">
                                                        <a class="px-3 py-2.5 mb-3 sm:mb-0 rounded-xl text-sm font-medium leading-6 bg-green hover:bg-green-700 text-white disabled:bg-green-100"
                                                            href="{{ route('warehouse.fulfillment.create.direct-option', ['company_id' => company_id(), 'document' => $transfer_order->id , 'document_type' => get_class(new Modules\Inventory\Models\TransferOrder())]) }}">
                                                            {{ trans('warehouse::fulfillments.components.create_fulfillment') }}
                                                        </a>
                                                    </div>
                                                </x-tabs.tab>

                                                {{-- <x-tabs.tab id="pick-pack-ship-fulfillment">
                                                    <div class="flex flex-wrap space-x-3 rtl:space-x-reverse mt-5">
                                                        <form id="create-fulfillment-from-sales-order"
                                                            action="{{ route('warehouse.fulfillment.store') }}"
                                                            method="post" class="w-full space-y-2">
                                                            @csrf
                                                            <div>
                                                                <label class="text-sm font-bold"
                                                                    for="name">{{ trans('warehouse::fulfillments.components.name') }}</label>
                                                                <input name="name" id="name"
                                                                    value="{{ $transfer_order->document_number }}"
                                                                    class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple">
                                                            </div>
                                                            <div>
                                                                <label class="text-sm font-bold"
                                                                    for="prepare_date">{{ trans('warehouse::fulfillments.components.prep_date') }}
                                                                    <span class="ml-1 text-red">*</span></label>
                                                                <input type="datetime-local" name="prepare_date"
                                                                    id="prepare_date" value="{{ now() }}"
                                                                    class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple">
                                                            </div>
                                                            <div>
                                                                <label class="text-sm font-bold"
                                                                    for="warehouse">{{ trans('warehouse::fulfillments.components.warehouse') }}
                                                                    <span class="ml-1 text-red">*</span></label>
                                                                <select name="warehouse" id="warehouse" required
                                                                    class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple">
                                                                    @foreach (fulfillment_warehouses() as $key => $warehouse)
                                                                        <option value="{{ $key }}"
                                                                            @if ($loop->first) selected @endif>
                                                                            {{ $warehouse }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div>
                                                                <label class="text-sm font-bold"
                                                                    for="assigned_user_id">{{ trans('warehouse::fulfillments.components.asgn_user') }}</label>
                                                                <select name="assigned_user_id" id="assigned_user_id"
                                                                    class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple">
                                                                    <option value="">--</option>
                                                                    @foreach (fulfillment_users() as $key => $user)
                                                                        <option value="{{ $key }}">
                                                                            {{ $user }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            <input type="hidden" name="document_id"
                                                                value="{{ $transfer_order->id }}">
                                                            <div class="flex justify-end">
                                                                <button
                                                                    class="px-3 py-1.5 mb-3 sm:mb-0 rounded-xl text-sm font-medium leading-6 bg-green hover:bg-green-700 text-white disabled:bg-green-100"
                                                                    type="submit">
                                                                    {{ trans('general.create') }}
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </x-tabs.tab> --}}
                                            </x-slot>
                                        </x-tabs>
                                    </div>
                                @else
                                    @php
                                        $fulfillment = sale_order_fulfillment_item($transfer_order->id);
                                    @endphp
                                    @if (!is_null($fulfillment))
                                        <ul class="list-none space-y-2 text-sm font-light text-black">
                                            <li>
                                                <span>{{ trans('warehouse::fulfillments.components.name') }}:</span>
                                                <a class="underline underline-offset-2 text-blue"
                                                    href="{{ route('warehouse.fulfillment.show', ['company_id' => company_id(), 'fulfillment' => $fulfillment->id]) }}">
                                                    {{ $fulfillment?->name }}</a>
                                            </li>
                                            <li>
                                                <span>{{ trans('warehouse::fulfillments.columns.status') }}:</span>
                                                @include('warehouse::fulfillments.partials.components.sales-order-fulfillment-badge')
                                            </li>
                                            <li>
                                                <span>{{ trans('warehouse::fulfillments.columns.warehouse') }}:</span>
                                                {{ $fulfillment?->warehouse?->name }}
                                            </li>
                                            <li>
                                                <span>{{ trans('warehouse::fulfillments.components.prep_date') }}:</span>
                                                {{ $fulfillment->prepare_date ? \Carbon\Carbon::create($fulfillment->prepare_date)->format('l jS \of F Y h:i:s A') : null }}
                                            </li>
                                        </ul>
                                    @endif
                                @endif
                            </x-slot>
                        </x-show.accordion>
                    @endcan
                </div>
            </div>

            <div class="w-full lg:w-7/12">
                <div class="p-7 shadow-2xl rounded-2xl">
                    {{-- company information --}}
                    <table class="border-bottom-1">
                        <tr>
                            <td style="width:20%; padding: 0 0 15px 0;" valign="top">
                                <img src="{{ asset(company()->logo) }}" height="70" width="70"
                                    alt="{{ setting('company.name') }}" />
                            </td>

                            <td class="text" style="width: 80%; padding: 0 0 15px 0;">
                                <h2 class="text-semibold text">
                                    {{ setting('company.name') }}
                                </h2>

                                <p>{!! setting('company.address') !!}</p>

                                @if (setting('company.tax_number'))
                                    <p>
                                        {{ trans('general.tax_number') }}: {{ setting('company.tax_number') }}
                                    </p>
                                @endif

                                @if (setting('company.phone'))
                                    <p>
                                        {{ setting('company.phone') }}
                                    </p>
                                @endif

                                <p>{{ setting('company.email') }}</p>
                            </td>
                        </tr>
                    </table>

                    {{-- title information --}}
                    <table>
                        <tr>
                            <td style="width: 60%; padding: 15px 0 15px 0;">
                                <h2 style="font-size: 12px; font-weight:600;">
                                    {{ trans('inventory::general.information') }}
                                </h2>
                            </td>
                        </tr>
                    </table>

                    <table>
                        <tr>
                            <td valign="top"
                                style="width: 30%; margin: 0px; padding: 8px 4px 0 0; font-size: 12px; font-weight:600;">
                                {{ trans('inventory::transferorders.source_warehouse') }}:
                            </td>

                            <td valign="top" class="border-bottom-dashed-black"
                                style="width:70%; margin: 0px; padding:  8px 0 0 0; font-size: 12px;">
                                {{ $transfer_order->source_warehouse->name }}
                            </td>
                        </tr>

                        <tr>
                            <td valign="top"
                                style="width: 30%; margin: 0px; padding: 8px 4px 0 0; font-size: 12px; font-weight:600;">
                                {{ trans('inventory::transferorders.destination_warehouse') }}:
                            </td>

                            <td valign="top" class="border-bottom-dashed-black"
                                style="width:70%; margin: 0px; padding:  8px 0 0 0; font-size: 12px;">
                                {{ $transfer_order->destination_warehouse->name }}
                            </td>
                        </tr>

                        <tr>
                            <td valign="top"
                                style="width: 30%; margin: 0px; padding: 8px 4px 0 0; font-size: 12px; font-weight:600;">
                                {{ trans('inventory::transferorders.name') }}:
                            </td>

                            <td valign="top" class="border-bottom-dashed-black"
                                style="width:70%; margin: 0px; padding:  8px 0 0 0; font-size: 12px;">
                                {{ $transfer_order->transfer_order }}
                            </td>
                        </tr>

                        <tr>
                            <td valign="top"
                                style="width: 30%; margin: 0px; padding: 8px 4px 0 0; font-size: 12px; font-weight:600;">
                                {{ trans('inventory::transferorders.number') }}:
                            </td>

                            <td valign="top" class="border-bottom-dashed-black"
                                style="width:70%; margin: 0px; padding:  8px 0 0 0; font-size: 12px;">
                                {{ $transfer_order->transfer_order_number }}
                            </td>
                        </tr>

                        <tr>
                            <td valign="top"
                                style="width: 30%; margin: 0px; padding: 8px 4px 0 0; font-size: 12px; font-weight:600;">
                                {{ trans('inventory::transferorders.date') }}:
                            </td>

                            <td valign="top" class="border-bottom-dashed-black"
                                style="width:70%; margin: 0px; padding:  8px 0 0 0; font-size: 12px;">
                                <x-date date="{{ $transfer_order->date }}" />
                            </td>
                        </tr>
                    </table>

                    <div class="row">
                        <div class="col-100">
                            <div class="text extra-spacing">
                                <table class="lines">
                                    <thead
                                        style="background-color:#55588b !important; -webkit-print-color-adjust: exact;">
                                        <tr>
                                            <th class="item text text-semibold text-left text-white"
                                                style="border-radius: 10px 0px 0px 10px;">
                                                {{ trans_choice('general.items', 2) }}
                                            </th>

                                            <th class="batch-number text text-semibold text-left text-white"
                                                style="border-radius: 0px 0px 0px 0px;">
                                                {{ trans_choice('items.batch_number', 2) }}
                                            </th>

                                            <th class="production-date text text-semibold text-left text-white"
                                                style="border-radius: 0px 0px 0px 0px;">
                                                {{ trans_choice('items.production_date', 2) }}
                                            </th>


                                            <th class="expire-date text text-semibold text-left text-white"
                                                style="border-radius: 0px 0px 0px 0px;">
                                                {{ trans_choice('items.expire_date', 2) }}
                                            </th>

                                            <th class="quantity text text-semibold text-white"
                                                style="border-radius: 0px 10px 10px 0px;">
                                                {{ trans('inventory::general.quantity') }}
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($transfer_order->transfer_order_items->count())
                                            @foreach ($transfer_order->transfer_order_items as $item)
                                                <tr>
                                                    <td class="item text">{{ $item->item->name }} <br /> </td>

                                                    @if (isset($item->item) && isset($item->batch_id))
                                                        @php
                                                            $inventoryItem = $item->item
                                                                ->inventory()
                                                                ->where('batch_id', $item->batch_id)
                                                                ->first();
                                                        @endphp
                                                        <td class="item text">
                                                            {{ $inventoryItem->batch?->number ?? 'N/A' }} <br />
                                                        </td>
                                                        <td class="item text">
                                                            {{ $inventoryItem->production_date ?? 'N/A' }}
                                                            <br />
                                                        </td>
                                                        <td class="item text">
                                                            {{ $inventoryItem->expire_date ?? 'N/A' }} <br />
                                                        </td>
                                                    @else
                                                        <td class="item text">N/A<br />
                                                        </td>
                                                        <td class="item text">N/A<br />
                                                        </td>
                                                        <td class="item text">N/A<br />
                                                        </td>
                                                    @endif

                                                    <td class="quantity text">{{ $item->transfer_quantity }}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="5" class="text text-center empty-items">
                                                    {{ trans('documents.empty_items') }}
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    @push('scripts_start')
        <link rel="stylesheet" href="{{ asset('public/css/print.css?v=' . version('short')) }}" type="text/css">
    @endpush

    <x-script alias="inventory" file="transfer_orders" />
</x-layouts.admin>
