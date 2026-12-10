<x-layouts.admin>
    <x-slot name="title">
        {{ trans_choice('inventory::general.manufacturers', 1) }} : {{ $manufacturer->name }}
    </x-slot>

    <x-slot name="content">
        @stack('manufacturer_name_start')
        <div class="p-4">
            <x-form.group.text name="name" label="{{ trans('general.name') }}" value="{{ $manufacturer->name }}"
                disabled />
            {{-- <div class="flex flex-col text-sm mb-5">
                        <div class="font-medium">{{ trans('general.name') }}</div>
                        <span>{{ $manufacturer->name }}</span>
                    </div> --}}
        </div>
        @stack('manufacturer_name_end')

        @stack('manufacturer_description_start')
        <div class="p-4">

            <x-form.group.text name="description" label="{{ trans('general.description') }}"
                value="{{ $manufacturer->description }}" disabled />
        </div>
        {{-- <div class="flex flex-col text-sm mb-5">
                        <div class="font-medium">{{ trans('general.description') }}</div>
                        <span>{{ $manufacturer->description }}</span>
                    </div> --}}
        @stack('manufacturer_description_end')

        @stack('manufacturer_item_start')
        <div class="p-4">
            <x-form.group.text name="item" label="{{ trans_choice('inventory::general.items', 1) }}"
                value="{{ $manufacturer->manufacturerItem->item->name }}" disabled />
            {{-- <div class="flex flex-col text-sm mb-5">
                        <div class="font-medium">{{ trans_choice('inventory::general.items', 1) }}</div>
                        <span>{{ $manufacturer->manufacturerItem->item->name }}</span>
                    </div> --}}
        </div>
        @stack('manufacturer_item_end')

        @stack('manufacturer_quantity_start')
        <div class="p-4">
            <x-form.group.text name="quantity" label="{{ trans('inventory::general.quantity') }}"
                value="{{ $manufacturer->manufacturerItem->quantity }}" disabled />
            {{-- <div class="flex flex-col text-sm mb-5">
                            <div class="font-medium">{{ trans('inventory::general.quantity') }}</div>
                            <span>{{ $manufacturer->manufacturerItem->quantity}}</span>
                        </div> --}}
        </div>
        @stack('manufacturer_quantity_end')



        @stack('component_item_start')
        <div class="flex items-center">
            <h3 class="flex items-center text-xl xl:text-2xl text-black font-light -ml-0.5 pt-4">
                {{trans('inventory::general.item_components')}} :
            </h3>
        </div>
        <div class="p-4">
            <x-table>
                <x-table.thead>
                    <x-table.tr class="flex items-center px-1">
                        <x-table.th class="w-10/12 sm:w-10/12">{{ trans_choice('general.name', 1) }}
                        </x-table.th>
                        <x-table.th class="w-2/12 hidden sm:table-cell">
                            {{ trans('inventory::general.quantity') }}</x-table.th>
                    </x-table.tr>
                </x-table.thead>
                <x-table.tbody>
                    @foreach ($compositeItemComponents as $item)
                        <x-table.tr data-table-list
                            class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                            <x-table.td class="w-10/12 sm:w-10/12">{{ $item->item->name }}</x-table.td>
                            <x-table.td class="w-2/12 hidden sm:table-cell">
                                {{ $item->quantity * $manufacturer->manufacturerItem->quantity }}</x-table.td>
                        </x-table.tr>
                    @endforeach
                </x-table.tbody>
            </x-table>
        </div>
        @stack('component_item_end')

    </x-slot>

    <x-script alias="inventory" file="manufacturer" />
</x-layouts.admin>
