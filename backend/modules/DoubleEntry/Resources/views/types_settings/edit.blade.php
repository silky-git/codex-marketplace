<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('double-entry::general.settings.name',1) }}</x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="double-entry-setting" method="POST" route="double-entry.types-settings.store">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head
                            title="{{ trans_choice('double-entry::general.settings.name',1) }}"/>
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text name="name" label="{{ trans('double-entry::general.settings.type_name') }}" :value="old('name',$types_setting->name)" required/>
                        <x-form.group.select name="class_id" label="{{ trans('double-entry::general.settings.main_group') }}" :options="$classes" :selected="$types_setting->class_id" />
                    </x-slot>
                </x-form.section>

                @can('update-double-entry-settings')
                    <x-form.section>
                        <x-slot name="foot">
                            <x-form.buttons :cancel="url()->previous()" />
                        </x-slot>
                    </x-form.section>
                @endcan
            </x-form>
        </x-form.container>
    </x-slot>

    @push('scripts_start')
        <script>
            var classes = @json($classes)
        </script>
        <script
            src="{{ asset('modules/DoubleEntry/Resources/assets/js/double-entry-settings.min.js?v=' . module_version('double-entry')) }}">
        </script>
    @endpush
</x-layouts.admin>
