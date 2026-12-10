<x-layouts.admin>
    <x-slot name="title">{{ trans('general.title.new', ['type' => trans_choice('inventory::general.modifiers', 1)]) }}</x-slot>

    <x-slot name="favorite"
        title="{{ trans('general.title.new', ['type' => trans_choice('inventory::general.modifiers', 1)]) }}"
        icon="tune"
        route="inventory.modifiers.create"
    ></x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="modifier" route="inventory.modifiers.store">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}" description="{{ trans('items.form_description.general') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text name="name" label="{{ trans('general.name') }}" />


                        <x-form.group.text label="{{ trans('general.price') }}" name="price" data-item="price" />


                        <x-form.input.select label="{{ trans_choice('general.types', 1) }}" name="type"  :options="['checkbox'=> trans('general.checkbox'), 'counter'=>trans('general.counter'),'radiobutton' => trans('general.radiobutton')]" />


                        <x-form.group.text label="{{ trans('general.quantity') }}" name="quantity" />


                        <x-form.group.text label="{{ trans('general.limit') }}" name="limit" />

                        <x-form.group.select multiple add-new name="tax_ids"
                        label="{{ trans_choice('general.taxes', 1) }}" :options="$taxes" not-required
                        :path="route('modals.taxes.create')" :field="['key' => 'id', 'value' => 'title']"
                        form-group-class="sm:col-span-3 el-select-tags-pl-38" />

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
