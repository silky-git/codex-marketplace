<x-form.section v-if="form.assign_cost_center == true">
    <x-slot name="head">
        <x-form.section.head title="{{ trans_choice('cost-centers::general.cost_centers', 1) }}"
            description="{{ trans('cost-centers::general.assign_cost_centers') }}" />
    </x-slot>

    <x-slot name="body">

        <div class="sm:col-span-7">

            <x-table>
                <x-table.thead>
                    <x-table.tr class="flex items-center px-1">
                        <x-table.th class="w-4/12 hidden sm:table-cell">
                            {{ trans_choice('cost-centers::general.cost_centers', 1) }}
                            <label class="text-red-600">*</label>
                        </x-table.th>

                        <x-table.th class="w-4/12 hidden text-center sm:table-cell">
                            {{ trans('cost-centers::general.precentage') }}
                            <label class="text-red-600">*</label>
                        </x-table.th>

                        <x-table.th class="w-4/12 hidden text-center sm:table-cell">
                            {{ trans('cost-centers::general.amount') }}
                        </x-table.th>
                    </x-table.tr>
                </x-table.thead>

                <x-table.tbody>
                    <x-table.tr data-table-list class="relative flex items-center border-b hover:bg-gray-100 px-1 group"
                    v-for="(row, index) in form.items" ::index="index">
                        <x-table.td class="w-4/12 hidden sm:table-cell">
                            <div class="flex flex-row items-center">

                                <x-form.group.select {{-- remote --}} {{-- remote_action="{{ route('cost-centers.search') . '?search=enabled:1' }}" --}} ::name="'items.' + index + '.cost_center_id'"
                                    value="" data-item="cost_center_id" name="cost_center"
                                    v-model="row.cost_center_id"
                                    label=""
                                    icon="university" :options="$cost_centers" form-group-class="sm:col-span-2" not-required
                                    @change="form.errors.clear('items.' + index + '.cost_center_id')"
                                    v-error="form.errors.has('items.' + index + '.cost_center_id')"
                                    v-error-message="form.errors.get('items.' + index + '.cost_center_id')" group />

                            </div>
                        </x-table.td>

                        <x-table.td class="w-4/12 hidden sm:table-cell">
                            <div class="flex flex-col" {{-- :class="[{ 'has-error': form.errors.has('items.' + index + '.opening_stock') }]" --}}>
                                <x-form.group.text ::name="'items.' + index + '.precentage'" value="0" data-item="precentage"
                                    v-model="row.precentage" @input="onCalculateTotal($event,index,'precentage')"
                                    v-error="form.errors.has('items.' + index + '.precentage')"
                                    v-error-message="form.errors.get('items.' + index + '.precentage')" />
                            </div>
                        </x-table.td>

                        <x-table.td class="w-4/12 hidden sm:table-cell">
                            <x-form.group.text ::name="'items.' + index + '.amount'" value="0" data-item="amount" v-model="row.amount"
                                @change="form.errors.clear('items.' + index + '.amount')" @input="onCalculateTotal($event,index,'amount')"
                                v-error="form.errors.has('items.' + index + '.amount')"
                                v-error-message="form.errors.get('items.' + index + '.amount')" />
                        </x-table.td>

                        <x-table.td class="w-1/12 hidden sm:table-cell none-truncate" override="class">
                            <x-button type="button" @click="onDeleteAddCostCenter(index)"
                                class="px-3 py-1.5 mb-3 sm:mt-2 sm:mb-0 rounded-xl text-sm font-medium leading-6 hover:bg-gray-200 disabled:bg-gray-50"
                                override="class">
                                <span
                                    class="w-full material-icons-outlined text-lg text-gray-300 group-hover:text-gray-500">delete</span>
                            </x-button>
                        </x-table.td>
                    </x-table.tr>

                    <x-table.tr id="addItem">
                        <x-table.td class="w-full hidden sm:table-cell">
                            <x-button type="button" override="class" @click="onAddCostCenter()"
                                class="w-full text-secondary flex items-center justify-center"
                                title="{{ trans('general.add') }}">
                                <span class="material-icons-outlined text-base font-bold mr-1">add</span>
                                {{ trans('general.form.add', ['field' => trans_choice('cost-centers::general.cost_centers', 1)]) }}
                            </x-button>
                        </x-table.td>
                    </x-table.tr>
                </x-table.tbody>
            </x-table>


        </div>


    </x-slot>
</x-form.section>
