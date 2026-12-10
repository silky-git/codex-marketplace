<x-form.container>
    <x-form

        action="{{route('marketplace.customer-group.store')}}"
        method="post"

    >

            <x-customergroup.form.general type="{{ $type }}"  />


        <x-customergroup.form.buttons type="{{ $type }}" />
    </x-form>
</x-form.container>
