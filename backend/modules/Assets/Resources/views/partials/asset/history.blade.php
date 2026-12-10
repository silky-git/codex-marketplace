@if($allotments->count())
    <x-table>
        <x-table.thead>
            <x-table.tr class="flex items-center px-1">
                <x-table.th class="w-4/12 hidden sm:table-cell" >
                    {{ trans_choice('employees::general.employees', 1) }}
                </x-table.th>

                <x-table.th class="w-4/12 hidden sm:table-cell" >
                    {{ trans('assets::allotments.given_date') }}
                </x-table.th>

                <x-table.th class="w-4/12 hidden sm:table-cell" >
                    {{ trans('assets::allotments.return_date') }}
                </x-table.th>
            </x-table.tr>
        </x-table.thead>

        <x-table.tbody>
                @foreach($allotments as $item)
                    <x-table.tr class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                        <x-table.th class="w-4/12 hidden sm:table-cell">
                            {{ $item->employee_name }}
                        </x-table.th>

                        <x-table.th class="w-4/12 hidden sm:table-cell">
                            <x-date :date="$item->given_date" />
                        </x-table.th>

                        <x-table.th class="w-4/12 hidden sm:table-cell">
                            <x-date :date="$item->return_date" />
                        </x-table.th>

                        <x-table.td class="p-0" override="class">
                            <x-table.actions :model="$item" />
                        </x-table.td>
                    </x-table.tr>
                @endforeach
        </x-table.tbody>
    </x-table>
@else
    <x-show.no-records image="modules/Assets/Resources/assets/img/no_records/history.png" :description="trans('assets::general.no_records.history')">
        <x-slot name="button">
            <button
                type="button"
                data-action="create_allotment_no_record"
                data-create-route="{{ route('assets.modals.asset.allotments.create', $asset->id) }}">
                <span class="bg-no-repeat bg-0-2 bg-0-full bg-gradient-to-b from-transparent transition-backgroundSize hover:bg-full-2 to-white">
                    {{ trans('assets::assets.allot') }}
                </span>
            </button>
        </x-slot>
    </x-show.no-records>
@endif
