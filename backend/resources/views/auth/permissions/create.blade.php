<x-layouts.admin>
    <x-slot name="title">
        {{ trans('general.title.new', ['type' => trans_choice('general.permissions', 2)]) }}
    </x-slot>

    <x-slot name="favorite"
        title="{{ trans('general.title.new', ['type' => trans_choice('general.permissions', 2)]) }}"
        icon="warehouses"
        route="permissions.create"
    ></x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="permission" route="permissions.store">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text name="display_name" label="{{ trans('general.name') }}" />

                        <x-form.group.text name="name" label="{{ trans('general.code') }}" />

                        <x-form.group.textarea name="description" label="{{ trans('general.description') }}" not-required/>
                    </x-slot>
                </x-form.section>

                @stack('create_permissions_start')

                <x-form.section>
                    <x-slot name="foot">
                        <x-form.buttons cancel-route="permissions.index" />
                    </x-slot>
                </x-form.section>
            </x-form>
        </x-form.container>
    </x-slot>

    <x-script folder="auth" file="permissions" />
</x-layouts.admin>

