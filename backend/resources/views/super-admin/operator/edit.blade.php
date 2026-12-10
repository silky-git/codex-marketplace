<x-layouts.superAdmin>
    <x-slot name="title">
        {{ trans('operator.edit') }}
    </x-slot>

    <x-slot name="content">
        <x-form.container>

            <x-form id="operator" method="PATCH" :route="['super_admin.operator.update', $operator->id]">

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="" description="" />
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="body">

                        <div class="sm:col-span-3 grid gap-x-8 gap-y-6">
                            <base-input label="{{ trans_choice('general.operator_companies', 1) }}"
                                not-required
                                class="sm:col-span-3 el-select-tags-pl-38 form-element-sm d-inline-block col-md-12 h-100">

                                <el-select v-model="form.operator_companies" multiple 
                                    placeholder="Select Value">
                                    <el-option v-for="(item, index) in operator_companies" :key="index"
                                        :label="item" :value="index">
                                    </el-option>
                                </el-select>
                            </base-input>
                        </div>

                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="foot">
                        <x-form.buttons cancel-route="super_admin.operator.index" />
                    </x-slot>
                </x-form.section>

            </x-form>
        </x-form.container>
    </x-slot>

    @push('scripts_start')
        <script type="text/javascript">
        
            var operator_companies = {!! json_encode($companies) !!};
            var selected_operator_companies = {!! json_encode($operatorCompanies) !!};

        </script>
    @endpush

    <x-script folder="superadmin" file="operators" />

</x-layouts.superAdmin>
