<x-layouts.admin>
    <x-slot name="title">
        {{ trans('general.title.edit', ['type' => trans_choice('general.customers', 1)]) }}
    </x-slot>

    <x-slot name="content">
        <x-customergroup.form.content type="customer" :model="$customer" hide-logo />
    </x-slot>


</x-layouts.admin>
