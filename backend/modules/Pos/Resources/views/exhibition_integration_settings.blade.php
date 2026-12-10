<x-layouts.admin>
    <x-slot name="title">
        {{ trans('pos::settings.exhibition_integration.title') }}
    </x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="setting" method="PATCH" route="pos.exhibition.settings.update">


                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="Exhibitions Dispatches"
                            description="Exhibition Dispatches Integration: This feature is only for expos. If not, please ignore this feature." />
                    </x-slot>

                    <x-slot name="body">

                        <x-form.group.checkbox name="enable_exhibition_integration" id="enable_exhibition_integration"
                            :options="['true' => 'Enable Exhibition Integration']" :checked="setting('pos.exhibition.enable_exhibition_integration')" checkbox-class="sm:col-span-6" />

                        <x-form.group.text v-show="form.enable_exhibition_integration == true"
                            name="exhibition_client_secret"
                            label="{{ trans('pos::settings.exhibition_integration.exhibition_client_secret') }}"
                            value="{{ setting('pos.exhibition.exhibition_client_secret') }}" not-required />

                        <x-form.group.text v-show="form.enable_exhibition_integration == true"
                            name="exhibition_client_id"
                            label="{{ trans('pos::settings.exhibition_integration.exhibition_client_id') }}"
                            value="{{ setting('pos.exhibition.exhibition_client_id') }}" not-required />

                        <x-form.group.text v-show="form.enable_exhibition_integration == true"
                            name="exhibition_port_code"
                            label="{{ trans('pos::settings.exhibition_integration.exhibition_port_code') }}"
                            value="{{ setting('pos.exhibition.exhibition_port_code') }}" not-required />

                        <x-form.group.text v-show="form.enable_exhibition_integration == true"
                            name="exhibition_declaration_number"
                            label="{{ trans('pos::settings.exhibition_integration.exhibition_declaration_number') }}"
                            value="{{ setting('pos.exhibition.exhibition_declaration_number') }}" not-required />



                        <div>
                            @php
                                $locale = app()->getLocale() == "ar-SA" ? "en" : "en";
                            @endphp
                            <date-picker 
                                element="exhibition_declaration_date"
                                v-model="form.exhibition_declaration_date" 
                                :color="'#021DA5'"  
                                :locale="'{{$locale}}'" 
                                format="iYYYY-iMM-iDD"
                                :calendar="'hijri'"   
                                :editable="false" 
                                :locale-config="localeConfig"
                                >
                            </date-picker>

                            <x-form.group.text v-show="form.enable_exhibition_integration == true"
                                id="exhibition_declaration_date" name="exhibition_declaration_date"
                                label="{{ trans('pos::settings.exhibition_integration.exhibition_declaration_date') }}"
                                value="{{ setting('pos.exhibition.exhibition_declaration_date') }}" not-required />

                        </div>


                    </x-slot>
                </x-form.section>

                @can('update-pos-exhibition-settings')
                    <x-form.section>
                        <x-slot name="foot">
                            <x-form.buttons :cancel="url()->previous()" />
                        </x-slot>
                    </x-form.section>
                @endcan
            </x-form>



            @if (!empty($exhibitions_integration))
                <ul
                    class="w-full text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <li class="w-full px-4 py-2 rounded-b-lg">Last Declaration Time :
                        {{ $exhibitions_integration->log_datetime ?? ' --- ' }}</li>
                    <li class="w-full px-4 py-2 rounded-b-lg">Number of items :
                        {{ count(json_decode($exhibitions_integration->payload, true)) ?? ' --- ' }}</li>
                </ul>
            @endif


        </x-form.container>
    </x-slot>


    <x-script file="pos/exhibition_integration" />

    @push('scripts')
        <script>
            window.enable_exhibition_integration = "{{ setting('pos.exhibition.enable_exhibition_integration') }}";
        </script>
    @endpush
</x-layouts.admin>
{{--
<template v-if="form.enable_inventory_integration === '1' || form.enable_inventory_integration === 1">
    {!! Form::label('table_users_warehouses', trans('pos::settings.inventory.assign_warehouses_to_salesclerks'), ['class' => 'form-control-label col-12']) !!}
    <div class="table-responsive">
        <table class="table table-flush table-hover" id="tbl-items">
            <thead class="thead-light">
            <tr class="row table-head-line">
                <th class="col-xs-6 col-sm-6">{{ trans_choice('general.users', 1) }}</th>
                <th class="col-xs-6 col-sm-6">{{ trans_choice('inventory::general.warehouses', 1) }}</th>
            </tr>
            </thead>
            <tbody>
                @foreach ($users_warehouses as $user_warehouse)
                    <tr class="row align-items-center border-top-1">
                        <td class="col-xs-6 col-sm-6">{{ $user_warehouse->name }}</td>
                        <td class="col-xs-6 col-sm-6">
                            {{ Form::selectGroup(
                                'warehouse_' . $user_warehouse->id,
                                '',
                                'warehouse',
                                $warehouses,
                                optional($user_warehouse->user_warehouse)->warehouse_id ?? setting('inventory.default_warehouse', 1),
                                [],
                                'col-12 mb-0'
                            ) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</template>
--}}
