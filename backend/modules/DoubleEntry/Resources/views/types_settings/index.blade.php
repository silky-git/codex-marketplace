<x-layouts.admin>
    <x-slot name="title">{{ trans('double-entry::general.settings.types_settings') }}</x-slot>

    <x-slot name="buttons">

        @can('update-double-entry-settings')
            <x-link href="{{ route('double-entry.types-settings.create') }}" kind="custom" class="{{ theme_btn_primary() }}">
                {{ trans('general.title.new', ['type' => trans_choice('general.types', 1)]) }}
            </x-link>
        @endcan
    </x-slot>

    <x-slot name="content">

        <x-index.container>
            @foreach ($groupedTypes as $className => $types)
                <div class="head f-16">
                    <x-form.section.head title="{{ trans($className) .trans_choice('general.types', 2)}} " description="" />
                </div>

                <div class="body">
                    <x-table>
                        <x-table.tbody>
                            @foreach ($types as $type)
                                @php
                                    $more_actions = [];

                                    if ($type->editable) {
                                        $more_actions = [
                                            [
                                                'title' => trans('general.edit'),
                                                'icon' => 'edit',
                                                'url' => route('double-entry.types-settings.edit', $type->id),
                                                'permission' => 'update-double-entry-settings',
                                            ],
                                            [
                                                'type' => 'delete',
                                                'title' => trans('general.delete'),
                                                'icon' => 'delete',
                                                'route' => 'double-entry.types-settings.destroy',
                                                'permission' => 'update-double-entry-settings',
                                                'model' => $type,
                                            ],
                                        ];
                                    }
                                @endphp

                                <x-table.tr data-table-list
                                    class="relative flex items-center  hover:bg-gray-100 px-1 group">
                                    <x-table.td class="w-4/12 sm:w-4/12">
                                        <div class="flex items-center">
                                            {{ trans($type->name) ?? trans('general.na') }}
                                        </div>
                                    </x-table.td>
                                    <x-table.td class="p-0" override="class">
                                        <x-table.actions :actions="$more_actions" />
                                    </x-table.td>
                                </x-table.tr>
                            @endforeach
                        </x-table.tbody>
                    </x-table>
                </div>
            @endforeach
        </x-index.container>
    </x-slot>
    @push('scripts_start')
        <script
            src="{{ asset('modules/DoubleEntry/Resources/assets/js/double-entry-settings.min.js?v=' . module_version('double-entry')) }}">
        </script>
    @endpush
</x-layouts.admin>
