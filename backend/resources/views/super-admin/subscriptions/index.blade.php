<x-layouts.superAdmin>
    <x-slot name="title">
        {{ trans('subscriptions.name') }}
    </x-slot>
    <x-slot name="buttons">
        <x-link href="{{ route('subscriptions.create') }}" kind="primary">
            {{ trans('plans.new') }}
        </x-link>
    </x-slot>
    <x-slot name="content">
        <x-table>
            <x-table.thead>
                <x-table.tr class="flex items-center px-1">
                    <x-table.th class="w-6/12 sm:w-6/12">
                        {{ trans('subscriptions.company') }}
                    </x-table.th>

                    <x-table.th class="w-6/12 sm:w-3/12">
                        {{ trans('subscriptions.plan') }}
                    </x-table.th>
                    <x-table.th class="w-6/12 sm:w-3/12">
                        {{ trans('subscriptions.features') }}
                    </x-table.th>

                    <x-table.th class="w-6/12 sm:w-3/12">
                        {{ trans('subscriptions.price') }}
                    </x-table.th>
                    <x-table.th class="w-6/12 sm:w-6/12">
                        {{ trans('subscriptions.start_date') }}
                    </x-table.th>
                    <x-table.th class="w-6/12 sm:w-6/12">
                        {{ trans('subscriptions.end_date') }}
                    </x-table.th>
                    <x-table.th class="w-6/12 sm:w-6/12">
                        {{ trans('subscriptions.duration') }}
                    </x-table.th>
                    <x-table.th class="w-6/12 sm:w-3/12">
                        {{ trans('subscriptions.status') }}
                    </x-table.th>

                    <x-table.th class="w-6/12 sm:w-3/12">
                    </x-table.th>

                </x-table.tr>
            </x-table.thead>
            <x-table.tbody>
                @php $count=0; @endphp
                @foreach ($subscriptions as $item)
                    @php
                        $plan = $item->plan ?? [];
                        $end_date = $item->end_date ?? '';
                        $price = $plan->price ?? 0;
                        $features = isset($plan->features) ? json_decode($plan->features, true) : [];

                        $device_limits_key = \App\Enums\DeviceType::key();

                        $device_limits = $features[$device_limits_key] ?? [];

                        if (isset($features[$device_limits_key])) {
                            unset($features[$device_limits_key]);
                        }
                    @endphp
                    <x-table.tr>
                        <x-table.td class="w-6/12 sm:w-6/12">
                            {{ $item->company->name }}
                        </x-table.td>
                        <x-table.td class="w-6/12 sm:w-3/12">
                            {{ $plan->name ?? '' }}
                        </x-table.td>
                        <x-table.td class="w-6/12 sm:w-3/12">
                            @if (!empty($features))
                                @foreach ($features as $key => $feature)
                                    <p>{{ $key }} -- {{ $feature }}</p>
                                    <hr />
                                @endforeach
                            @endif

                            @if (!empty($device_limits))
                                @foreach ($device_limits as $device => $limit)
                                    <p>{{ $device }} -- {{ $limit }}</p>
                                    <hr />
                                @endforeach
                            @endif
                        </x-table.td>
                        <x-table.td class="w-6/12 sm:w-3/12">
                            @money($price, 'SAR', true)
                        </x-table.td>
                        <x-table.td class="w-6/12 sm:w-6/12">
                            {{ $item->start_date ?? '' }}
                        </x-table.td>
                        <x-table.td class="w-6/12 sm:w-6/12">
                            {{ $item->end_date ?? '' }}
                        </x-table.td>
                        <x-table.td class="w-6/12 sm:w-6/12">
                            @php
                                if (!empty($end_date)) {
                                    if (Carbon\Carbon::parse($end_date)->isFuture()) {
                                        echo '<span
                                    class="text-xs py-1 px-2.5 leading-none text-center whitespace-nowrap align-baseline font-medium bg-green-200 text-green-600 rounded-full">' .
                                            trans('subscriptions.expired_in_days', ['number' => Carbon\Carbon::parse($item->end_date)->diffInDays(Carbon\Carbon::now())]) .
                                            '</span>';
                                    } else {
                                        echo '<span
                                    class="text-xs py-1 px-2.5 leading-none text-center whitespace-nowrap align-baseline font-medium bg-yellow-200 text-yellow-600 rounded-full">' .
                                            trans('subscriptions.expired_days_ago', ['number' => Carbon\Carbon::parse($item->end_date)->diffInDays(Carbon\Carbon::now())]) .
                                            '</span>';
                                    }
                                }
                            @endphp
                        </x-table.td>
                        <x-table.td class="w-6/12  sm:w-3/12 ">
                            @if (isset($item->enabled) && $item->enabled)
                                <span
                                    class="text-xs py-1 px-2.5 leading-none text-center whitespace-nowrap align-baseline font-medium bg-green-200 text-green-600 rounded-full">Active</span>
                            @else
                                <span
                                    class="text-xs py-1 px-2.5 leading-none text-center whitespace-nowrap align-baseline font-medium bg-red-200 text-red-600 rounded-full">Inactive</span>
                            @endif
                        </x-table.td>

                        <x-table.td kind="action">
                            <x-table.actions :model="$item" />
                        </x-table.td>
                    </x-table.tr>
                @endforeach
            </x-table.tbody>
        </x-table>

        <x-pagination :items="$subscriptions" />

    </x-slot>

    <x-script folder="superadmin" file="subscriptions" />

</x-layouts.superAdmin>
