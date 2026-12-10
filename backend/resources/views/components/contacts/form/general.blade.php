<x-form.section>
    <x-slot name="head">
        <x-form.section.head title="{{ trans($textSectionGeneralTitle) }}"
            description="{{ trans($textSectionGeneralDescription) }}" />
    </x-slot>

    @php
        $contacts = [];
        if (!empty($contact) && method_exists($contact, 'getTranslations')) {
            $contacts = $contact->getTranslations('name');
        }

    @endphp

    <x-slot name="body">
        @if (!$hideName)
            <x-form.group.lang-text name="name" :value="$contacts" label="{{ trans('general.name') }}" />
        @endif

        <div class="sm:col-span-3 grid gap-x-8 gap-y-6">
            @if (!$hideEmail)
                <x-form.group.text name="email" label="{{ trans($textEmail) }}" required />
            @endif

            @if (isVendor())
                <?php $groups=\Modules\Marketplace\Models\CustomerGroup::all();?>
                    <x-form.group.select name="customer_group_id" label="Customer-group" :options="$groups" not-required />
            @endif

            @if (! $hidePhone)
                <x-form.group.text name="phone" label="{{ trans($textPhone) }}" required />
            @endif

            @if (!$hideWebsite)
                <x-form.group.text name="website" label="{{ trans($textWebsite) }}" not-required />
            @endif

            @if (!$hideReference)
                <x-form.group.text name="reference" label="{{ trans($textReference) }}" not-required />
            @endif
        </div>

        {{-- @dump($doubleEntryModuleEnabled) --}}
        <br>

        <div class="sm:col-span-3">
            @if ($doubleEntryModuleEnabled)
                <div class="mt-9">
                        <x-tooltip id="tooltip-client_portal-text" placement="bottom"
                            message="{{ trans('double-entry::general.create_chart_of_account') }}">

                            @if(!empty($contact))
                            <x-form.group.checkbox ::disabled="(form.create_chart_of_account == 1 || form.create_chart_of_account == 'true')" name="create_chart_of_account" :options="['1' => trans('double-entry::general.create_chart_of_account')]"
                                checkbox-class="sm:col-span-6" />
                            @else
                            <x-form.group.checkbox  name="create_chart_of_account" :options="['1' => trans('double-entry::general.create_chart_of_account')]"
                                checkbox-class="sm:col-span-6" />
                            @endif

                        </x-tooltip>
                </div>
            @endif

        </div>

        <div class="sm:col-span-3">
            @if (!$hideCanLogin)
                <div class="mt-9">
                    @if (empty($contact))
                        <x-tooltip id="tooltip-client_portal-text" placement="bottom"
                            message="{{ trans('customers.can_login_description') }}">
                            <x-form.group.checkbox name="create_user" :options="['1' => trans('customers.can_login')]" @input="onCanLogin($event)"
                                checkbox-class="sm:col-span-6" />
                        </x-tooltip>
                    @else
                        @if ($contact->user_id)
                            <x-form.group.checkbox name="create_user" :options="['1' => trans('customers.user_created')]" checkbox-class="sm:col-span-6"
                                checked />
                        @else
                            <x-tooltip id="tooltip-client_portal-text" placement="bottom"
                                message="{{ trans('customers.can_login_description') }}">
                                <x-form.group.checkbox name="create_user" :options="['1' => trans('customers.can_login')]"
                                    checkbox-class="sm:col-span-6" @input="onCanLogin($event)" />
                            </x-tooltip>
                        @endif
                    @endif
                </div>
            @endif

            @if (!$hideLogo)
                <x-form.group.file name="logo" label="{{ trans_choice('general.pictures', 1) }}" not-required />
            @endif
        </div>
    </x-slot>
</x-form.section>
