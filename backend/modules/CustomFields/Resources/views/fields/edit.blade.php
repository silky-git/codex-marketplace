<x-layouts.admin>
    <x-slot name="title">
        {{ trans('general.title.edit', ['type' => trans_choice('custom-fields::general.fields', 1)]) }}
    </x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form
                id="field"
                method="PATCH"
                :route="['custom-fields.fields.update', $field->id]"
                :model="$field">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head
                            :title="trans('general.general')"
                            :description="trans('custom-fields::general.section-head.general')" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text name="name" label="{{ trans('general.name') }}" />
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head
                            :title="trans_choice('general.types', 1)"
                            :description="trans('custom-fields::general.section-head.type')" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.select
                            name="type_id"
                            :label="trans_choice('general.types', 1)"
                            :options="$types"
                            change="onChangeType"
                            required />

                        <x-form.group.select
                            name="rule"
                            :label="trans('custom-fields::general.form.rule')"
                            :options="$validation_rules"
                            :selected="$selected_validation_rules"
                            multiple
                            not-required />

                        <template v-if="can_type === 'values'">
                            <div class="form-group relative sm:col-span-6">
                                <x-form.label name="items">
                                    {{ trans('custom-fields::general.form.items') }}
                                </x-form.label>

                                <x-table>
                                    <x-table.thead>
                                        <x-table.tr class="flex items-center px-1">
                                            <x-table.th class="w-10/12">
                                                {{ trans('custom-fields::general.form.value') }}
                                            </x-table.th>
                                            <x-table.th class="w-2/12" kind="right">
                                                {{ trans('general.actions') }}
                                            </x-table.th>
                                        </x-table.tr>
                                    </x-table.thead>

                                    <x-table.tbody>
                                        <x-table.tr v-for="(row, index) in items" v-bind:index="index" class="relative flex items-center px-1 border-b" override="class">
                                            <x-table.td class="w-11/12">
                                                <x-form.group.text
                                                    name="values[]"
                                                    v-model="row.values" />
                                            </x-table.td>

                                            <x-table.td class="w-1/12" kind="right">
                                                <div class="group">
                                                    <x-button
                                                        type="button"
                                                        v-on:click="onDeleteItem(index)"
                                                        :title="trans('general.delete')"
                                                        class="w-6 h-7 rounded-lg p-0 group-hover:bg-gray-100"
                                                        override="class"
                                                    >
                                                        <span class="w-full material-icons-outlined text-lg text-center text-gray-300 group-hover:text-gray-500">delete</span>
                                                    </x-button>
                                                </div>
                                            </x-table.td>
                                        </x-table.tr>

                                        <tr class="flex">
                                            <td class="w-full">
                                                <button
                                                    type="button"
                                                    v-on:click="onAddItem"
                                                    class="w-full h-10 flex items-center justify-center border-b text-purple font-medium disabled:bg-gray-200 hover:bg-gray-100"
                                                >
                                                    <span class="material-icons-outlined text-base font-bold ltr:mr-1 rtl:ml-1">add</span>
                                                    {{ trans('custom-fields::general.add_value') }}
                                                </button>
                                            </td>
                                        </tr>
                                    </x-table.tbody>
                                </x-table>

                                <div class="invalid-feedback d-block"
                                    v-if="{{ 'form.errors.has("' . 'items' . '")' }}"
                                    v-html="{{ 'form.errors.get("' . 'items' . '")' }}">
                                </div>
                            </div>
                        </template>

                        <template v-else-if="can_type === 'value'">
                            <x-form.group.text
                                name="value"
                                :label="trans_choice('general.defaults', 1) . ' ' . trans('custom-fields::general.form.value')"
                                not-required />
                        </template>
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head
                            :title="trans_choice('custom-fields::general.locations', 1)"
                            :description="trans('custom-fields::general.section-head.location')" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.select
                            name="location_id"
                            :label="trans_choice('custom-fields::general.locations', 1)"
                            :options="$locations"
                            change="onChangeLocation"/>

                        <x-form.group.select
                            name="sort"
                            :label="trans('custom-fields::general.sort')"
                            :options="$sort_values"
                            change="onChangeSort"
                            dynamicOptions="sorts"
                            v-disabled="disabled.sort"/>

                        <x-form.group.select
                            name="order"
                            :label="trans('custom-fields::general.order')"
                            :options="$orders"
                            dynamicOptions="orders"
                            v-disabled="disabled.order"/>
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head
                            :title="trans('custom-fields::general.design')"
                            :description="trans('custom-fields::general.section-head.design')" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.select
                            name="class"
                            :label="trans('general.width')"
                            :options="$width_options"
                            sort-options="false"
                            not-required />

                        <x-form.group.select
                            name="show"
                            :label="trans('custom-fields::general.show')"
                            :options="$shows" />
                    </x-slot>
                </x-form.section>

                <x-form.group.switch name="enabled" label="{{ trans('general.enabled') }}" />

                <x-form.section>
                    <x-slot name="foot">
                        <x-form.buttons cancel-route="custom-fields.fields.index" />
                    </x-slot>
                </x-form.section>
            </x-form>
        </x-form.container>
    </x-slot>

    @push('scripts_start')
        <script type="text/javascript">
            var field_values = {!! json_encode($custom_field_values) !!};
            var view = {!! json_encode($view) !!};
            var edit_sorts = {!! json_encode($sort_values) !!};
            var orders = {!! json_encode($orders) !!};
            var field_location_id = {!! json_encode($field->location_id) !!};
            var field_sort = {!! json_encode($field->sort) !!};
        </script>
    @endpush

    <x-script alias="custom-fields" file="custom-fields-fields" />
</x-layouts.admin>
