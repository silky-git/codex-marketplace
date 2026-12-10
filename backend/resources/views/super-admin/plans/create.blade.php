<x-layouts.superAdmin>
    <x-slot name="title">
        {{ trans('plans.add_new') }}
    </x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="plan" route="plans.store">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="" description="" />
                    </x-slot>

                    <x-slot name="body">
                        @foreach (language()->allowed() as $key => $lang)
                            @php
                                $name = str_replace('-', '_', $key);
                            @endphp
                            <x-form.group.text not-required name="{{ $name }}" label="Name {{ $lang }}"
                                data-field="name" />
                        @endforeach

                    </x-slot>
                </x-form.section>


                <x-form.section>
                    <x-slot name="body">
                        <x-form.group.number pattern="[0-9.]+" not-required name="price"
                            label="{{ trans('plans.price') }}" />
                        <x-form.group.number required name="duration" label="{{ trans('plans.fields.duration') }}" />
                        <div class="sm:col-span-3"></div>
                        <x-form.group.toggle name="is_trail" label="{{ trans('plans.fields.is_trail') }}" />

                    </x-slot>
                </x-form.section>

                <x-form.group.switch name="enabled" label="{{ trans('general.enabled') }}" />


                @php

                    $features = [
                        'bills' => '',
                        'items' => '',
                        'users' => '',
                        'vendors' => '',
                        'invoices' => '',
                        'customers' => '',
                        'warehouses' => '',
                    ];
                @endphp
                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">
                            @foreach ($features as $key => $item)
                                <x-table.th class="w-6/12 sm:w-3/12">
                                    {{ $key }}
                                </x-table.th>
                            @endforeach
                        </x-table.tr>
                    </x-table.thead>
                    <x-table.tbody>
                        <x-table.tr>
                            @foreach ($features as $fkey => $item)
                                <x-table.td class="w-6/12 sm:w-3/12">
                                    <x-form.input.text name="{{ $fkey }}" label=""
                                        id="features-{{ $fkey }}" value="{{ $item }}"
                                        data-field="features" v-model="form.features.{{ $fkey }}"
                                        @change="form.errors.clear('features.{{ $fkey }}')" />
                                    <div class="text-red text-sm mt-1 block"
                                        v-if="form.errors.has('features.{{ $fkey }}')"
                                        v-html="form.errors.get('features.{{ $fkey }}')"></div>
                                </x-table.td>
                            @endforeach
                        </x-table.tr>
                    </x-table.tbody>
                </x-table>

                <h2 class="text-lg font-semibold mt-4">Device Subscription: Mobile, Tablet, and Terminal </h2>
                <sub class="text-sm text-gray-500">Enter the number of devices that can be used for each type of device
                    subscription.</sub>

                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">
                            @foreach ($device_limits as $key => $item)
                                <x-table.th class="w-6/12 sm:w-3/12">
                                    {{ $key }}
                                </x-table.th>
                            @endforeach
                        </x-table.tr>
                    </x-table.thead>
                    <x-table.tbody>
                        <x-table.tr>
                            @foreach ($device_limits as $fkey => $item)
                                <x-table.td class="w-6/12 sm:w-3/12">
                                    <x-form.input.text name="{{ $fkey }}" label=""
                                        id="device_limits-{{ $fkey }}" value="{{ $item }}"
                                        data-field="device_limits" v-model="form.device_limits.{{ $fkey }}"
                                        @change="form.errors.clear('device_limits.{{ $fkey }}')" />
                                    <div class="text-red text-sm mt-1 block"
                                        v-if="form.errors.has('device_limits.{{ $fkey }}')"
                                        v-html="form.errors.get('device_limits.{{ $fkey }}')"></div>
                                </x-table.td>
                            @endforeach
                        </x-table.tr>
                    </x-table.tbody>
                </x-table>





                <x-form.section>
                    <x-slot name="foot">
                        <x-form.buttons cancel-route="plans.index" />
                    </x-slot>
                </x-form.section>
            </x-form>
        </x-form.container>
    </x-slot>

    <x-script folder="superadmin" file="plans" />

</x-layouts.superAdmin>
