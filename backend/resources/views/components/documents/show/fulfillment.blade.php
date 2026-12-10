@can('create-warehouse-fulfillment')
    <x-show.accordion type="fulfillment" :open="$accordionActive == 'fulfillment'">
        <x-slot name="head">
            <x-show.accordion.head title="{{ trans_choice('warehouse::fulfillments.name', 2) }}"
                description="{{ trans('warehouse::fulfillments.descriptions.sales_order_widget') }}" />
        </x-slot>

        <x-slot name="body">
            @if (sale_order_fulfillment_count($document->id) == 0)
                <div class="mt-8">
                    <x-tabs active="direct-fulfillment">
                        <x-slot name="navs">
                            <x-tabs.nav id="direct-fulfillment"
                                name="{{ trans('warehouse::fulfillments.components.direct_fulfillment') }}" active
                                class="relative px-8 text-sm text-black text-left pb-2 cursor-pointer transition-all border-b tabs-link" />
                            <x-tabs.nav id="pick-pack-ship-fulfillment"
                                name="{{ trans('warehouse::fulfillments.components.pps_option') }}"
                                class="relative px-8 text-sm text-black text-left pb-2 cursor-pointer transition-all border-b tabs-link" />
                        </x-slot>

                        <x-slot name="content">
                            <x-tabs.tab id="direct-fulfillment">
                                <div class="mt-5 relative">
                                    <a class="px-3 py-2.5 mb-3 sm:mb-0 rounded-xl text-sm font-medium leading-6 bg-green hover:bg-green-700 text-white disabled:bg-green-100"
                                        href="{{ route('warehouse.fulfillment.create.direct-option', ['company_id' => company_id(), 'document' => $document->id]) }}">
                                        {{ trans('warehouse::fulfillments.components.create_fulfillment') }}
                                    </a>
                                </div>
                            </x-tabs.tab>

                            <x-tabs.tab id="pick-pack-ship-fulfillment">
                                <div class="flex flex-wrap space-x-3 rtl:space-x-reverse mt-5">
                                    <form id="create-fulfillment-from-sales-order"
                                        action="{{ route('warehouse.fulfillment.store') }}" method="post"
                                        class="w-full space-y-2">
                                        @csrf
                                        <div>
                                            <label class="text-sm font-bold"
                                                for="name">{{ trans('warehouse::fulfillments.components.name') }}</label>
                                            <input name="name" id="name" value="{{ $document->document_number }}"
                                                class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple">
                                        </div>
                                        <div>
                                            <label class="text-sm font-bold"
                                                for="prepare_date">{{ trans('warehouse::fulfillments.components.prep_date') }}
                                                <span class="ml-1 text-red">*</span></label>
                                            <input type="datetime-local" name="prepare_date" id="prepare_date"
                                                value="{{ now() }}"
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

                                        <input type="hidden" name="document_id" value="{{ $document->id }}">
                                        <div class="flex justify-end">
                                            <button
                                                class="px-3 py-1.5 mb-3 sm:mb-0 rounded-md text-sm font-medium leading-6 bg-schemePrimary-blue hover:bg-schemeTertiary-blue text-white disabled:bg-green-100"
                                                type="submit">
                                                {{ trans('general.create') }}
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </x-tabs.tab>
                        </x-slot>
                    </x-tabs>
                </div>
            @else
                @php
                    $fulfillment = sale_order_fulfillment_item($document->id);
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
