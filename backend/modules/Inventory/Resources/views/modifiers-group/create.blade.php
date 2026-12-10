<x-layouts.admin>
    <x-slot name="title">{{ trans('general.title.new', ['type' => trans_choice('inventory::general.modifiers-group', 1)]) }}</x-slot>

    <x-slot name="favorite"
        title="{{ trans('general.title.new', ['type' => trans_choice('inventory::general.modifiers-group', 1)]) }}"
        icon="tune"
        route="inventory.modifiers-group.create"
    ></x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="modifier" route="inventory.modifiers-group.store">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}" description="{{ trans('items.form_description.general') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text name="name" label="{{ trans('general.name') }}"/>
                        <x-form.input.select multiple name="modifiers" label="{{ trans_choice('inventory::general.modifiers', 2) }}" :options="$modifiers"  />
                        <x-form.group.number name="min" label="{{ trans('general.min') }}" />
                        <x-form.group.number name="max" label="{{ trans('general.max') }}" />
                    </x-slot>
                </x-form.section>

                @can("create-inventory-modifiers")
                    <x-form.section>
                        <x-slot name="foot">
                            <x-form.buttons cancel-route="inventory.modifiers.index" />
                        </x-slot>
                    </x-form.section>
                @endcan
            </x-form>
        </x-form.container>
    </x-slot>

    <x-script file="inventory/modifiers" />
</x-layouts.admin>
