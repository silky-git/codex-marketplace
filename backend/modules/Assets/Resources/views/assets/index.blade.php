<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('assets::general.assets', 2) }}</x-slot>

    <x-slot name="favorite"
        title="{{ trans_choice('assets::general.assets', 1) }}"
        icon="devices"
        route="assets.assets.index"
    ></x-slot>

    <x-slot name="buttons">
        @can('create-assets-assets')
            <x-link href="{{ route('assets.assets.create') }}" class="bg-schemePrimary-blue text-white hover:bg-schemeTertiary-blue disabled:bg-green-100">
                {{ trans('general.title.new', ['type' => trans('assets::general.name')]) }}
            </x-link>
        @endcan
    </x-slot>

    <x-slot name="content">
        @if ($assets->count() || request()->get('search', false))
            <x-index.container>
                <x-index.search
                    search-string="Modules\Assets\Models\Asset"
                    bulk-action="Modules\Assets\BulkActions\Asset"
                />

                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">
                            <x-table.th class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                <x-index.bulkaction.all />
                            </x-table.th>

                            <x-table.th class="w-2/12 hidden sm:table-cell">
                                <x-sortablelink column="name" title="{{ trans('general.name') }}" />
                            </x-table.th>

                            <x-table.th class="w-2/12 hidden sm:table-cell">
                                <x-sortablelink column="category.name" title="{{ trans_choice('general.categories', 1) }}" />
                            </x-table.th>

                            <x-table.th class="w-2/12 hidden sm:table-cell">
                                <x-sortablelink column="employee_name" title="{{ trans_choice('employees::general.employees', 1) }}" />
                            </x-table.th>

                            <x-table.th class="w-2/12 hidden sm:table-cell">
                                <x-sortablelink column="given_date" title="{{ trans('assets::allotments.given_date') }}" />
                            </x-table.th>

                            <x-table.th class="w-2/12 hidden sm:table-cell">
                                <x-sortablelink column="status" title="{{ trans_choice('general.statuses', 1) }}" />
                            </x-table.th>
                        </x-table.tr>
                    </x-table.thead>

                    <x-table.tbody>
                        @foreach($assets as $item)
                            <x-table.tr href="{{ route('assets.assets.show', $item->id) }}" data-table-list class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                                <x-table.td class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                    <x-index.bulkaction.single id="{{ $item->id }}" name="{{ $item->name }}" />
                                </x-table.td>

                                <x-table.td class="w-2/12 hidden truncate sm:table-cell">
                                    {{ $item->name }}
                                </x-table.td>

                                <x-table.td class="w-2/12 hidden text-left sm:table-cell">
                                    {{ $item->category->name }}
                                </x-table.td>

                                <x-table.td class="w-2/12 hidden text-left sm:table-cell">
                                    {{ $item->latest_allotment->employee_name }}
                                </x-table.td>

                                <x-table.td class="w-2/12 hidden text-left sm:table-cell">
                                    @if($item->latest_allotment->employee_name !== trans('general.na'))
                                        <x-date date="{{ $item->latest_allotment->given_date }}" />
                                        @else
                                        {{ trans('general.na') }}
                                    @endif
                                </x-table.td>

                                <x-table.td class="w-2/12 hidden text-left sm:table-cell">
                                    {!! $item->status !!}
                                </x-table.td>

                                <x-table.td kind="action">
                                    <x-table.actions :model="$item" />
                                </x-table.td>
                            </x-table.tr>
                        @endforeach
                    </x-table.tbody>
                </x-table>

                <x-pagination :items="$assets" />
            </x-index.container>
        @else
            <x-empty-page
                group="assets"
                page="assets"
                docs-category="hr"
            />
        @endif
    </x-slot>

    <x-script folder="assets" file="assets" />
</x-layouts.admin>
