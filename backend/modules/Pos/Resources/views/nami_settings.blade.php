<x-layouts.admin>
    <x-slot name="title">
        {{ trans('pos::settings.nami.title') }}
    </x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="setting" method="PATCH" route="pos.nami.settings.update">


                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="" description="{{ trans('pos::settings.nami.description') }}" />
                    </x-slot>


                    <x-slot name="body">
                        <x-form.group.toggle name="enable_nami" :options="['true' => 'Enable nami Integration']"
                            label="{{ trans('pos::settings.nami.enable_nami') }}" :value="setting('pos.nami.enable_nami')"
                            form-group-class="sm:col-span-6" />

                        <x-form.group.text name="terminal_ip_address"
                            label="{{ trans('pos::settings.nami.terminal_ip_address') }}"
                            v-bind:disabled="form.enable_nami == 0"
                            value="{{ setting('pos.nami.terminal_ip_address') }}" not-required />

                        <x-form.group.text name="terminal_port"
                            label="{{ trans('pos::settings.nami.terminal_port') }}"
                            v-bind:disabled="form.enable_nami == 0"
                            value="{{ setting('pos.nami.terminal_port') }}" not-required />

                        <x-form.group.text name="cash_register_no"
                            label="{{ trans('pos::settings.nami.cash_register_no') }}"
                            v-bind:disabled="form.enable_nami == 0"
                            value="{{ setting('pos.nami.cash_register_no') }}" not-required />

                        <x-form.group.text name="ecr_reference_no"
                            label="{{ trans('pos::settings.nami.ecr_reference_no') }}"
                            v-bind:disabled="form.enable_nami == 0"
                            value="{{ setting('pos.nami.ecr_reference_no') }}" not-required />


                    </x-slot>
                </x-form.section>

                @can('update-pos-settings')
                    <x-form.section>
                        <x-slot name="foot">
                            <x-form.buttons :cancel="url()->previous()" />
                        </x-slot>
                    </x-form.section>
                @endcan
            </x-form>


        </x-form.container>
    </x-slot>


    <x-script file="pos/nami" />

    @push('scripts')
        <script>
            window.enable_nami_integration = "{{ setting('pos.nami.enable_nami') }}";
        </script>
    @endpush
</x-layouts.admin>
