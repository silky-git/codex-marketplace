<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('general.items', 2) }}</x-slot>

    <x-slot name="favorite"
        title="{{ trans_choice('general.items', 2) }}"
        icon="inventory_2"
        route="items.index"
    ></x-slot>

    <x-slot name="buttons">
        @can('create-common-items')
            <x-link href="{{ route('items.create') }}" kind="custom" class="{{ theme_btn_primary() }}">
                {{ trans('general.title.new', ['type' => trans_choice('general.items', 1)]) }}
            </x-link>
        @endcan
    </x-slot>

    <x-slot name="moreButtons">
        <x-dropdown id="dropdown-more-actions">
            <x-slot name="trigger">
                <span class="material-icons">more_horiz</span>
            </x-slot>
        </x-dropdown>
    </x-slot>

    <x-slot name="content">
        @if ($items->count() || request()->get('search', false))
            <x-index.container>
                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">
                            <x-table.th class="w-6/12 sm:w-4/12">
                                <x-slot name="first">
                                    <x-sortablelink column="name" title="{{ trans('general.name') }}" />
                                </x-slot>
                            </x-table.th>
                            <x-table.th class="w-6/12 sm:w-3/12" kind="amount">
                                <x-slot name="first">
                                    <x-sortablelink column="sale_price" title="{{ trans('items.sale_price') }}" />
                                </x-slot>
                                <x-slot name="second">
                                    <x-sortablelink column="purchase_price" title="{{ trans('items.purchase_price') }}" />
                                </x-slot>
                            </x-table.th>
                        </x-table.tr>
                    </x-table.thead>

                    <x-table.tbody>
                        @foreach($items as $item)
                                <x-table.td class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                    <x-index.bulkaction.single id="{{ $item->id }}" name="{{ $item->name }}" />
                                </x-table.td>

                                <x-table.td class="relative w-6/12 sm:w-3/12" kind="amount">
                                    <x-slot name="first">
                                        @if ($item->sale_price)
                                            <x-money :amount="$item->sale_price" :currency="setting('default.currency')" convert />
                                        @else
                                            <x-empty-data />
                                        @endif
                                    </x-slot>
                                    <x-slot name="second">
                                        @if ($item->purchase_price)
                                            <x-money :amount="$item->purchase_price" :currency="setting('default.currency')" convert />
                                        @else
                                            <x-empty-data />
                                        @endif
                                    </x-slot>
                                </x-table.td>

                            </x-table.tr>
                        @endforeach
                    </x-table.tbody>
                </x-table>

                <x-pagination :items="$items" />
            </x-index.container>
        @else
            <x-empty-page group="common" page="items" />
        @endif
    </x-slot>

    <x-script folder="common" file="items" />
</x-layouts.admin>
