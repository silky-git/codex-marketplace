<x-layouts.admin>
    <x-slot name="title">{{ trans('general.title.edit', ['type' => trans_choice('inventory::general.modifiers', 1)]) }}</x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="modifier" method="PATCH" :route="['inventory.modifiers.update', $modifier]" :model="$modifier">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text name="name" label="{{ trans('general.name') }}" value="{{ $modifier->name }}" />


                        <x-form.group.text label="{{ trans('general.price') }}" name="price" value="{{ $modifier->price }}" />


                        <x-form.input.select label="{{ trans_choice('general.types', 1) }}" name="type"  :options="['checkbox'=> trans('general.checkbox'), 'counter'=>trans('general.counter')]" value="{{ $modifier->type }}" />


                        <x-form.group.text label="{{ trans('general.quantity') }}" name="quantity" value="{{ $modifier->quantity }}" />


                        <x-form.group.text label="{{ trans('general.limit') }}" name="limit" value="{{ $modifier->limit }}"/>

                        {{-- <x-form.group.select multiple add-new name="tax_ids" label="{{ trans_choice('general.taxes', 1) }}" :options="$taxes"
                        :selected="$selected_tax" not-required :path="route('modals.taxes.create')"
                        :field="['key' => 'id', 'value' => 'name']" form-group-class="sm:col-span-3 el-select-tags-pl-38" /> --}}

                        <base-input label="{{ trans_choice('general.taxes', 1) }}" not-required
                            class="sm:col-span-3 el-select-tags-pl-38 form-element-sm d-inline-block col-md-12 h-100">

                            <el-select v-model="form.tax_ids" multiple @remove-tag="removeTaxElement"
                                placeholder="Select Value">
                                <el-option v-for="(item, index) in taxes" :key="index"
                                    :label="item" :value="index">
                                </el-option>
                            </el-select>
                        </base-input>

                    </x-slot>
                </x-form.section>

                {{-- <x-form.group.switch name="enabled" label="{{ trans('general.enabled') }}" /> --}}

                @can("update-inventory-modifiers")
                    <x-form.section>
                        <x-slot name="foot">
                            <x-form.buttons cancel-route="inventory.modifiers.index" />
                        </x-slot>
                    </x-form.section>
                @endcan
            </x-form>
        </x-form.container>
    </x-slot>

    @push('scripts_start')
        <script type="text/javascript">
            var taxes = {!! json_encode($taxes) !!};
            var selected_tax = {!! json_encode($modifier->taxes) !!};
        </script>
    @endpush

    <x-script file="inventory/modifiers" />
</x-layouts.admin>

