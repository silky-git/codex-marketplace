<x-layouts.superAdmin>
    <x-slot name="title">
        {{ trans('subscriptions.add_new') }}
    </x-slot>

    @push('css')
        <style>
            .non-clickable {
                pointer-events: none;
                background-color: #f0f0f0;
                /* Optional: Change the background color */
                opacity: 0.6;
                /* Optional: Make it look disabled */
            }
        </style>
    @endpush

    <x-slot name="content">
        <x-form.container>

            <x-form id="subscriptions" route="subscriptions.store">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="" description="" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.select sort-options="false" name="company_id" :label="trans_choice('budgets::general.period', 1)" :options="$companies">
                        </x-form.group.select>
                    </x-slot>
                </x-form.section>


                <x-form.section>
                    <x-slot name="body">

                        <x-form.group.select change="onChangePlan" name="plan_id" :label="trans_choice('budgets::general.period', 1)" :options="$plans">
                        </x-form.group.select>
                    </x-slot>
                </x-form.section>


                <x-form.section>
                    <x-slot name="body">
                        <x-form.group.date name="start_date" label="{{ trans('reconciliations.start_date') }}"
                            icon="calendar_today" date-format="Y-m-d" autocomplete="off"
                            form-group-class="col-span-10 lg:col-span-5 xl:col-span-2" change="setEndDate" />

                        <x-form.group.text name="end_date" label="{{ trans('reconciliations.end_date') }}"
                            icon="calendar_today" autocomplete="off" :readonly="true"
                            form-group-class="col-span-10 lg:col-span-5 xl:col-span-2" />
                    </x-slot>
                </x-form.section>
                <x-form.section>
                    <x-slot name="body">
                        <x-form.group.number not-required name="price" v-disabled="true"
                            placeholder="{{ trans('general.code') }}" label="price"
                            form-group-class="sm:col-span-7 non-clickable"
                            input-group-class="input-group-alternative" />
                    </x-slot>
                </x-form.section>
                <div>
                    <x-table>
                        <x-table.thead>
                            <x-table.tr class="flex items-center px-1">
                                <x-table.th class="w-6/12 sm:w-3/12" v-for="(row, index) in form.features"
                                    v-bind:index="index">
                                    @{{ index }}
                                </x-table.th>
                            </x-table.tr>
                        </x-table.thead>
                        <x-table.tbody>
                            <x-table.tr>
                                <x-table.td class="w-6/12 sm:w-3/12" v-for="(value, key) in form.features"
                                    v-bind:index="key">
                                    <p>@{{ value }}</p>
                                </x-table.td>
                            </x-table.tr>
                        </x-table.tbody>
                    </x-table>
                </div>


                <div>
                    <h2 class="text-lg font-semibold mt-4">Device Subscription: Mobile, Tablet, and Terminal </h2>

                    <x-table>
                        <x-table.thead>
                            <x-table.tr class="flex items-center px-1">
                                <x-table.th class="w-6/12 sm:w-3/12" v-for="(row, index) in form.device_limits"
                                    v-bind:index="index">
                                    @{{ index }}
                                </x-table.th>
                            </x-table.tr>
                        </x-table.thead>
                        <x-table.tbody>
                            <x-table.tr>
                                <x-table.td class="w-6/12 sm:w-3/12" v-for="(value, key) in form.device_limits"
                                    v-bind:index="key">
                                    <p>@{{ value }}</p>
                                </x-table.td>
                            </x-table.tr>
                        </x-table.tbody>
                    </x-table>
                </div>

                <x-form.section>
                    <x-slot name="foot">
                        <pre></pre>
                        <x-form.buttons cancel-route="plans.index" />
                    </x-slot>
                </x-form.section>
            </x-form>
        </x-form.container>
    </x-slot>

    <x-script folder="superadmin" file="subscriptions" />

</x-layouts.superAdmin>
