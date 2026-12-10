<x-layouts.admin>
    <x-slot name="title">
        {{ trans('pay-tabs::general.name') }}
    </x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="setting" method="PATCH" route="pay-tabs.settings.update">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}"
                            description="{!! trans('pay-tabs::settings.description') !!}" />
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('pay-tabs::settings.form.profile_id.label') }}"
                            description="{{ trans('pay-tabs::settings.form.profile_id.description') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text name="profile_id"
                            label="{{ trans('pay-tabs::settings.form.profile_id.label') }}"
                            value="{{ setting('pay-tabs.profile_id') }}" required />

                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('pay-tabs::settings.form.server_key.label') }}"
                            description="{{ trans('pay-tabs::settings.form.server_key.description') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text name="server_key"
                            label="{{ trans('pay-tabs::settings.form.server_key.label') }}"
                            value="{{ setting('pay-tabs.server_key') }}" required />

                    </x-slot>
                </x-form.section>

                <x-form.group.switch name="enabled" label="{{ trans('general.enabled') }}" :value="setting('pay-tabs.enabled')" />

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('pay-tabs::settings.form.currency.label') }}"
                            description="{{ trans('pay-tabs::settings.form.currency.description') }}" />
                    </x-slot>



                    @php
                        $flipped = array_flip(['AED', 'EGP', 'SAR', 'OMR', 'JOD', 'US']);
                    @endphp

                    <x-slot name="body">
                        <x-form.group.select :selected="setting('pay-tabs.currency')" name="currency" :label="trans('pay-tabs::settings.form.currency.label')" :options="$currency" />
                    </x-slot>
                </x-form.section>
                @can('update-pay-tabs-settings')
                    <x-form.section>
                        <x-slot name="foot">
                            <x-form.buttons :cancel="url()->previous()" />
                        </x-slot>
                    </x-form.section>
                @endcan
            </x-form>
        </x-form.container>

    </x-slot>
    <x-script folder="settings" file="settings" />

</x-layouts.admin>
