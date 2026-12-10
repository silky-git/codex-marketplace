<x-layouts.superAdmin>
    <x-slot name="title">
        {{ trans_choice('plans.name', 2) }}
    </x-slot>
    <x-slot name="buttons">
        <x-link href="{{ route('plans.create') }}" kind="primary">
            {{ trans('plans.new') }}
        </x-link>
    </x-slot>
    <x-slot name="content">
        <x-table>
            <x-table.thead>
                <x-table.tr class="flex items-center px-1">
                    <x-table.th>
                        #
                    </x-table.th>
                    <x-table.th class="w-6/12 sm:w-3/12">
                        {{ trans_choice('plans.name', 1) }}
                    </x-table.th>
                    <x-table.th class="w-6/12 sm:w-3/12">
                        {{ trans('plans.features') }}
                    </x-table.th>
                    <x-table.th class="w-6/12 sm:w-3/12">
                        {{ trans('plans.price') }}
                    </x-table.th>
                    <x-table.th class="w-6/12 sm:w-3/12">
                    </x-table.th>
                </x-table.tr>
            </x-table.thead>
            <x-table.tbody>
                @php $count=0; @endphp
                @foreach ($plans as $item)
                    @php
                        $features = json_decode($item->features, true);
                        $device_limits_key = \App\Enums\DeviceType::key();

                        $device_limits = $features[$device_limits_key] ?? [];

                        if (isset($features[$device_limits_key])) {
                            unset($features[$device_limits_key]);
                        }


                    @endphp
                    <x-table.tr>
                        <x-table.td class="w-6/12 sm:w-3/12">
                            {{ ++$count }}
                        </x-table.td>
                        <x-table.td class="w-6/12 sm:w-3/12">
                            {{ $item->name }}
                            @if (!$item->enabled)
                                <x-index.disable text="{{ trans_choice('plans.name', 1) }}" />
                            @endif
                        </x-table.td>
                        <x-table.td class="w-6/12 sm:w-3/12">
                            @foreach ($features as $fkey => $feature)
                                <span><b>{{ $fkey }}</b> {{ $feature }} </span>
                                <hr>
                            @endforeach

                            @foreach ($device_limits as $device => $limit)
                                <span><b>{{ $device }}</b> {{ $limit }} </span>
                                <hr>
                            @endforeach

                        </x-table.td>
                        <x-table.td class="w-6/12 sm:w-3/12">
                            {{ money($item->price, 'SAR', true) }}
                        </x-table.td>

                        <x-table.td kind="action">
                            <x-table.actions :model="$item" />
                        </x-table.td>
                    </x-table.tr>
                @endforeach
            </x-table.tbody>
        </x-table>

        <x-pagination :items="$plans" />
        <x-script folder="superadmin" file="plans" />

    </x-slot>
</x-layouts.superAdmin>
