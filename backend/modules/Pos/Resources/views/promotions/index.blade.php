<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('pos::general.promotions', 2) }}</x-slot>


    <x-slot name="buttons">

        <x-link href="{{ route('pos.promotions.create') }}" kind="custom" class="{{ theme_btn_primary() }}">
            {{ trans('general.title.new', ['type' => trans_choice('pos::general.promotions', 1)]) }}
        </x-link>

    </x-slot>

    <x-slot name="content">
        @if ($promotions->count() || request()->get('search', false))
            <x-index.container>
                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">
                            <x-table.th class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                <x-index.bulkaction.all />
                            </x-table.th>

                            <x-table.th class="w-4/12 hidden sm:table-cell">
                                <x-sortablelink column="name" title="{{ trans('pos::general.type') }}" />
                            </x-table.th>
                            <x-table.th class="w-4/12 hidden sm:table-cell">
                                <x-sortablelink column="start_date" title="{{ trans('general.start_date') }}" />
                            </x-table.th>
                            <x-table.th class="w-4/12 hidden sm:table-cell">
                                <x-sortablelink column="end_date" title="{{ trans('general.end_date') }}" />
                            </x-table.th>
                            <x-table.th class="w-4/12 hidden sm:table-cell">
                                <x-sortablelink column="start_time" title="{{ trans('pos::general.start_time') }}" />
                            </x-table.th>
                            <x-table.th class="w-4/12 hidden sm:table-cell">
                                <x-sortablelink column="end_time" title="{{ trans('pos::general.end_time') }}" />
                            </x-table.th>
                            <x-table.th class="w-4/12 hidden sm:table-cell">
                                <x-sortablelink column="discount" title="{{ trans('pos::general.discount') }}" />
                            </x-table.th>


                        </x-table.tr>
                    </x-table.thead>

                    <x-table.tbody>
                        @foreach ($promotions as $item)
                            @php
                                $more_actions = [
                                    [
                                        'title' => trans('general.edit'),
                                        'icon' => 'edit',
                                        'url' => route('pos.promotions.edit', $item->id),
                                        'permission' => 'update-pos-promotions',
                                    ],
                                    [
                                        'type' => 'delete',
                                        'title' => trans('general.delete'),
                                        'icon' => 'delete',
                                        'route' => 'pos.promotions.destroy',
                                        'permission' => 'delete-pos-promotions',
                                        'model' => $item,
                                    ],
                                ];
                            @endphp
                            <x-table.tr href="{{ route('pos.promotions.edit', $item->id) }}" data-table-list
                                class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                                <x-table.td class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                    <x-index.bulkaction.single id="{{ $item->id }}" name="{{ $item->type }}" />
                                </x-table.td>

                                <x-table.td class="w-4/12 hidden truncate sm:table-cell">
                                    {{ $item->type }}
                                </x-table.td>
                                <x-table.td class="w-4/12 hidden truncate sm:table-cell">
                                    {{ $item->start_date }}
                                </x-table.td>
                                <x-table.td class="w-4/12 hidden truncate sm:table-cell">
                                    {{ $item->end_date }}
                                </x-table.td>
                                <x-table.td class="w-4/12 hidden truncate sm:table-cell">
                                    {{ $item->start_time }}
                                </x-table.td>
                                <x-table.td class="w-4/12 hidden truncate sm:table-cell">
                                    {{ $item->end_time }}
                                </x-table.td>
                                <x-table.td class="w-4/12 hidden truncate sm:table-cell">
                                    {{ $item->discount_percentage }}
                                </x-table.td>



                                <x-table.td class="p-0" override="class">
                                    <x-table.actions :actions="$more_actions" />
                                </x-table.td>
                            </x-table.tr>
                        @endforeach
                    </x-table.tbody>
                </x-table>

                <x-pagination :items="$promotions" />
            </x-index.container>
        @else
            <x-empty-page group="pos" page="promotions" docs-category="pos" />
        @endif
    </x-slot>

    @push('scripts_start')
    <script type="text/javascript">
        var promotion_items = false;
        var locale = {!! json_encode(app()->getLocale()) !!};
    </script>
@endpush

<x-script file="inventory/bundles" />


</x-layouts.admin>
