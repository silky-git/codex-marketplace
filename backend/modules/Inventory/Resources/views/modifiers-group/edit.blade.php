<x-layouts.admin>
    <x-slot name="title">{{ trans('general.title.edit', ['type' => trans_choice('inventory::general.modifiers-group', 1)]) }}</x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="modifier" method="PATCH" :route="['inventory.modifiers-group.update', $modifiersGroup]" :model="$modifiersGroup">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}" />
                    </x-slot>

                    <x-slot name="body">

                        <x-form.group.text name="name" label="{{ trans('general.name') }}" value="{{ $modifiersGroup->name }}" />

                        {{-- <x-form.input.select multiple name="modifiers" label="{{ trans('general.modifier') }}" :options="$modifiers" selected /> --}}

                        <base-input label="{{ trans('inventory::general.modifiers') }}"
                            class="sm:col-span-3 el-select-tags-pl-38 form-element-sm d-inline-block col-md-12 h-100">

                            <el-select v-model="form.modifiers" multiple @remove-tag="removeModifierElement" 
                                placeholder="Select Value">
                                <el-option v-for="(item, index) in modifiers" :key="index"
                                    :label="item" :value="index">
                                </el-option>
                            </el-select>
                        </base-input>
                        <x-form.group.number name="min" label="{{ trans('general.min') }}" value="{{$modifiersGroup->min}}"/>
                        <x-form.group.number name="max" label="{{ trans('general.max') }}" value="{{$modifiersGroup->max}}"/>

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
            var modifiers = {!! json_encode($modifiers) !!};
            var selected_modifiers = {!! json_encode($selected_modifiers) !!};
        </script>
    @endpush

    <x-script file="inventory/modifiers" />
</x-layouts.admin>

