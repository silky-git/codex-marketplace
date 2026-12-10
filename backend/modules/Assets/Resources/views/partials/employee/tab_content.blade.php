<component v-bind:is="component"></component>
<notifications></notifications>

@if($assets->count())
    <x-table>
        <x-table.thead>
            <x-table.tr class="flex items-center px-1">
                <x-table.th class="w-2/12 hidden sm:table-cell" >
                    {{ trans('general.name') }}
                </x-table.th>

                <x-table.th class="w-3/12 hidden sm:table-cell" >
                    {{ trans_choice('general.categories', 1) }}
                </x-table.th>

                <x-table.th class="w-3/12 hidden sm:table-cell" >
                    {{ trans('assets::allotments.given_date') }}
                </x-table.th>

                <x-table.th class="w-3/12 hidden sm:table-cell" >
                    {{ trans_choice('general.statuses', 1) }}
                </x-table.th>
            </x-table.tr>
        </x-table.thead>

        <x-table.tbody>
            @foreach($assets as $item)
                <x-table.tr class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                    <x-table.th class="w-2/12 hidden sm:table-cell">
                        {{ $item->name }}
                    </x-table.th>

                    <x-table.th class="w-3/12 hidden sm:table-cell">
                        {{ $item->category->name }}
                    </x-table.th>

                    <x-table.th class="w-3/12 hidden sm:table-cell">
                        <x-date date="{{ $item->latest_allotment->given_date }}" />
                    </x-table.th>

                    <x-table.th class="w-3/12 hidden sm:table-cell">
                        {{ $item->status }}
                    </x-table.th>

                    <x-table.td class="p-0" override="class">
                        <x-table.actions :model="$item" />
                    </x-table.td>
                </x-table.tr>
            @endforeach
        </x-table.tbody>
    </x-table>
@else
    <x-show.no-records :url="route('assets.assets.create')" :text-action="trans('general.title.new', ['type' => trans('assets::general.name')])" image="modules/Assets/Resources/assets/img/no_records/emplooyes_assets.png" :description="trans('assets::general.no_records.employee')" />
@endif

<x-script alias="assets" file="employee" />
