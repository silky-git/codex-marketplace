<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('employees::general.employees', 2) }}</x-slot>

    <x-slot name="favorite"
        title="{{ trans_choice('employees::general.employees', 2) }}"
        icon="groups"
        route="employees.employees.index"
    ></x-slot>

    <x-slot name="buttons">
        @can('create-employees-employees')
            <x-link href="{{ route('employees.employees.create') }}" kind="custom" class="{{ theme_btn_primary() }}">
                {{ trans('general.title.new', ['type' => trans_choice('employees::general.employees', 1)]) }}
            </x-link>
        @endcan
    </x-slot>

    <x-slot name="moreButtons">
        <x-dropdown id="dropdown-more-actions">
            <x-slot name="trigger">
                <span class="material-icons">more_horiz</span>
            </x-slot>

            @can('create-employees-employees')
                <x-dropdown.link href="{{ route('import.create', ['employees', 'employees']) }}">
                    {{ trans('import.import') }}
                </x-dropdown.link>
            @endcan

            <x-dropdown.link href="{{ route('employees.employees.export', request()->input()) }}">
                {{ trans('general.export') }}
            </x-dropdown.link>
        </x-dropdown>
    </x-slot>

    <x-slot name="content">
        @if ($employees->count() || request()->get('search', false))
            <x-index.container>
                <x-index.search
                    search-string="Modules\Employees\Models\Employee"
                    bulk-action="Modules\Employees\BulkActions\Employees"
                />

                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">
                            <x-table.th class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                <x-index.bulkaction.all />
                            </x-table.th>

                            <x-table.th class="w-3/12 hidden sm:table-cell">
                                <x-sortablelink column="contact.name" title="{{ trans('general.name') }}" />
                            </x-table.th>

                            <x-table.th class="w-3/12 hidden sm:table-cell">
                                <x-sortablelink column="contact.email" title="{{ trans('general.email') }}" />
                            </x-table.th>

                            <x-table.th class="w-3/12 hidden sm:table-cell">
                                <x-sortablelink column="department.name" title="{{ trans_choice('employees::general.departments', 1) }}" />
                            </x-table.th>

                            <x-table.th class="w-3/12 hidden sm:table-cell">
                                <x-sortablelink column="hired_at" title="{{ trans('employees::employees.hired_at') }}" />
                            </x-table.th>
                        </x-table.tr>
                    </x-table.thead>

                    <x-table.tbody>
                        @foreach($employees as $item)
                            <x-table.tr href="{{ route('employees.employees.show', $item->id) }}" data-table-list class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                                <x-table.td class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                    <x-index.bulkaction.single id="{{ $item->id }}" name="{{ $item->name }}" />
                                </x-table.td>

                                <x-table.td class="w-3/12 hidden truncate sm:table-cell">
                                    {{ $item->name }}

                                    @if (! $item->contact->enabled)
                                        <x-index.disable text="{{ trans_choice('employees::general.employees', 1) }}" />
                                    @endif
                                </x-table.td>

                                <x-table.td class="w-3/12 hidden text-left sm:table-cell">
                                    {{ $item->email }}
                                </x-table.td>

                                <x-table.td class="w-3/12 hidden text-left sm:table-cell">
                                    {{ $item->department->name ?? 'N/A' }}
                                </x-table.td>

                                <x-table.td class="w-3/12 hidden text-left sm:table-cell">
                                    <x-date date="{{ $item->hired_at }}" />
                                </x-table.td>

                                <x-table.td class="p-0" override="class">
                                    <x-table.actions :model="$item" />
                                </x-table.td>
                            </x-table.tr>
                        @endforeach
                    </x-table.tbody>
                </x-table>

                <x-pagination :items="$employees" />
            </x-index.container>
        @else
            <x-empty-page group="employees" page="employees" docs-category="hr" />
        @endif
    </x-slot>

    <x-script folder="employees" file="employees" />

</x-layouts.admin>
