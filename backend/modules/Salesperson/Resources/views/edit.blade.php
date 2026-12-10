<x-layouts.admin>
    <x-slot name="title">{{ trans('salesperson::general.name') }}</x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="salesperson" method="POST" route="salesperson.settings.update">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}" description="{{ trans('salesperson::general.description') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.select name="default_position" label="{{ trans('salesperson::general.default_position') }}" :options="$departments" :selected="old('default_position', setting('salesperson.default_position'))" />
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="foot">
                        <x-form.buttons :cancel="url()->previous()" />
                    </x-slot>
                </x-form.section>
            </x-form>
        </x-form.container>
    </x-slot>

    <x-script alias="salesperson" file="salespersons" />
</x-layouts.admin>