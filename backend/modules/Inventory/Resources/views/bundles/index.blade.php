<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('inventory::general.bundles', 2) }}</x-slot>

    <x-slot name="favorite"
        title="{{ trans_choice('inventory::general.bundles', 2) }}"
        icon="tune"
        route="inventory.bundles.index"
    ></x-slot>

    <x-slot name="buttons">

            <x-link href="{{ route('inventory.bundles.create') }}" kind="custom" class="{{ theme_btn_primary() }}">
                {{ trans('general.title.new', ['type' => trans_choice('inventory::general.bundles', 1)]) }}
            </x-link>

    </x-slot>

    <x-slot name="content">
        @if ($bundles->count() || request()->get('search', false))
            <x-index.container>
                <x-index.search
                    search-string="Modules\Inventory\Models\modifier"
                    bulk-action="Modules\Inventory\BulkActions\bundles"
                />

                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">
                            <x-table.th class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                <x-index.bulkaction.all />
                            </x-table.th>

                            <x-table.th class="w-10/12 hidden sm:table-cell">
                                <x-sortablelink column="name" title="{{  trans('general.name') }}" />
                            </x-table.th>
                            <x-table.th class="w-10/12 hidden sm:table-cell">
                                <x-sortablelink column="description" title="{{  trans('general.description') }}" />
                            </x-table.th>
                            <x-table.th class="w-10/12 hidden sm:table-cell">
                                <x-sortablelink column="price" title="{{  trans('inventory::items.price') }}" />
                            </x-table.th>

                         
                        </x-table.tr>
                    </x-table.thead>

                    <x-table.tbody>
                        @foreach($bundles as $item)
                        @php
                                $more_actions = [
                                    [
                                        'title' => trans('general.edit'),
                                        'icon' => 'edit',
                                        'url' => route('inventory.bundles.edit',$item->id),
                                        'permission' => 'update-inventory-variants',
                                    ],
                                    [
                                        'type' => 'delete',
                                        'title' => trans('general.delete'),
                                        'icon' => 'delete',
                                        'route' => 'inventory.bundles.destroy',
                                        'permission' => 'delete-inventory-variants',
                                        'model' => $item,
                                    ]
                                ];
                        @endphp
                            <x-table.tr href="{{ route('inventory.bundles.edit', $item->id) }}" data-table-list class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                                <x-table.td class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                    <x-index.bulkaction.single id="{{ $item->id }}" name="{{ $item->name }}" />
                                </x-table.td>

                                <x-table.td class="w-10/12 hidden truncate sm:table-cell">
                                    {{ $item->name }}
                                </x-table.td>
                                <x-table.td class="w-10/12 hidden truncate sm:table-cell">
                                    {{ $item->description }}
                                </x-table.td>
                                <x-table.td class="w-10/12 hidden truncate sm:table-cell">
                                    {{ $item->price }}
                                </x-table.td>

                            

                                <x-table.td class="p-0" override="class">
                                    <x-table.actions :actions="$more_actions" />
                                </x-table.td>
                            </x-table.tr>
                        @endforeach
                    </x-table.tbody>
                </x-table>

                <x-pagination :items="$bundles" />
            </x-index.container>
        @else
            <x-empty-page group="inventory" page="bundles" docs-category="inventory" />
        @endif
    </x-slot>

    @push('scripts_start')
        <script type="text/javascript">
            var bundles_items = false;
            var locale = {!! json_encode(app()->getLocale()) !!};
        </script>
    @endpush

    <x-script file="inventory/bundles" />
</x-layouts.admin>
