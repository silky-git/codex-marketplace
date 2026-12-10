
<x-layouts.admin>
    <x-slot name="title">
        {{ trans_choice('general.permissions', 2) }}
    </x-slot>

    <x-slot name="favorite"
        title="{{ trans_choice('general.permissions', 2) }}"
        icon="warehouses"
        route="permissions.index"
    ></x-slot>

    <x-slot name="buttons">
        @can('create-auth-permissions')
            <x-link href="{{ route('permissions.create') }}" kind="custom" class="{{ theme_btn_primary() }}">
                {{ trans('general.title.new', ['type' => trans_choice('general.permissions', 1)]) }}
            </x-link>
        @endcan
    </x-slot>

    <x-slot name="content">
        @if ($permissions->count() || request()->get('search', false))
            <x-index.container>
                <x-index.search
                    search-string="App\Models\Auth\Permission"
                    bulk-action="App\BulkActions\Auth\Permissions"
                />

                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">
                            <x-table.th class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                <x-index.bulkaction.all />
                            </x-table.th>

                            <x-table.th class="w-5/12 hidden sm:table-cell">
                                <x-sortablelink column="name" title="{{ trans('general.name') }}" />
                            </x-table.th>

                            <x-table.th class="w-3/12 hidden sm:table-cell">
                                <x-sortablelink column="category.code" title="{{ trans('general.code') }}" />
                            </x-table.th>

                            <x-table.th class="w-2/12 hidden sm:table-cell">
                                <x-sortablelink column="description" title="{{ trans('general.description') }}" />
                            </x-table.th>
                        </x-table.tr>
                    </x-table.thead>

                    <x-table.tbody>
                        @foreach($permissions as $item)
                            <x-table.tr  data-table-list class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                                <x-table.td class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                    <x-index.bulkaction.single id="{{ $item->id }}" name="{{ $item->name }}" />
                                </x-table.td>

                                <x-table.td class="w-5/12 hidden sm:table-cell">
                                    <x-slot name="first" class="flex">
                                       <a href="{{ route('permissions.edit', $item->id) }}">
                                            {{ $item->display_name }}
                                       </a>
                                    </x-slot>
                                </x-table.td>

                                <x-table.td class="w-3/12 hidden sm:table-cell">
                                    {{ $item->name }}
                                </x-table.td>

                                <x-table.td class="w-2/12 hidden sm:table-cell">
                                    {{ $item->description }}
                                </x-table.td>

                                <x-table.td kind="action">
                                    <x-table.actions :model="$item" />
                                </x-table.td>
                            </x-table.tr>
                        @endforeach
                    </x-table.tbody>
                </x-table>

                <x-pagination :items="$permissions" />
            </x-index.container>
        @else
            <x-empty-page 
            :title="trans_choice('general.permissions', 2)"
            :description="trans('general.description')"
            page="permissions"
            hideButtonImport="true"
            />
        @endif
    </x-slot>

    <x-script folder="auth" file="permissions" />
</x-layouts.admin>
