<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('zatca::general.logs', 2) }}</x-slot>

    <x-slot name="favorite" title="{{ trans_choice('zatca::general.logs', 2) }}" icon="inventory_2"
        route="inventory.items.index"></x-slot>

    <x-slot name="content">

        <x-table>
            <x-table.thead>
                <x-table.tr class="flex items-center px-1">
                    <x-table.th class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                        <x-index.bulkaction.all />
                    </x-table.th>

                    <x-table.th class="w-4/12 hidden sm:table-cell">
                        <x-sortablelink column="name" title="{{ trans('general.id') }}" />
                    </x-table.th>

                    <x-table.th class="w-4/12 hidden sm:table-cell">
                        <x-sortablelink column="name" title="{{ trans('general.name') }}" />
                    </x-table.th>

                    <x-table.th class="w-3/12 hidden text-left sm:table-cell">
                        <x-sortablelink column="values" title="{{ trans('general.price') }}" />
                    </x-table.th>

                    <x-table.th class="w-3/12 hidden text-left sm:table-cell">
                        <x-sortablelink column="type" title="{{ trans_choice('general.types', 2) }}" />
                    </x-table.th>

                    <x-table.th class="w-3/12 hidden text-left sm:table-cell">
                        <x-sortablelink column="values" title="{{ trans('general.quantity') }}" />
                    </x-table.th>

                    <x-table.th class="w-3/12 hidden text-left sm:table-cell">
                        <x-sortablelink column="values" title="{{ trans('general.limit') }}" />
                    </x-table.th>

                    <x-table.th class="w-3/12 hidden text-left sm:table-cell">
                        <x-sortablelink column="values" title="{{ trans('general.limit') }}" />
                    </x-table.th>
                </x-table.tr>
            </x-table.thead>

            <x-table.tbody>

                @foreach ($logs as $log)
                    <x-table.tr href="#" data-table-list
                        class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                        <x-table.td class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                            @if ($log->status != 'resolved')
                                <x-index.bulkaction.single id="{{ $log->id }}" name="{{ $log->name }}" />
                            @endif
                        </x-table.td>

                        <x-table.td class="w-3/12 hidden text-left sm:table-cell">
                            <a href="{{ $log->invoice_link }}" class="text-blue-500">
                                {{ optional($log->document)->document_number }}
                            </a>
                        </x-table.td>

                        <x-table.td class="w-4/12 hidden items-center truncate sm:table-cell">
                            {{ substr($log->error_message,0,23) }}

                            @if ($log->status == 'resolved')
                                <x-index.disable text="ssss"
                                    text-color="text-green" disable-text="reported successfully"/>
                            @else
                                <x-index.disable text="" text-color="text-red" disable-text="not reported to zatca" />
                            @endif
                        </x-table.td>

                        <x-table.td class="w-3/12 hidden text-left sm:table-cell">
                            {{ $log->log }}
                        </x-table.td>

                        <x-table.td
                            class="w-3/12 hidden text-left sm:table-cell {{ $log->status == 'resolved' ? 'text-green' : 'text-red' }}">
                            {{ trans('zatca::general.' . $log->status) }}
                        </x-table.td>

                        <x-table.td class="w-3/12 hidden truncate sm:table-cell">
                            {{ $log->document_type }}
                        </x-table.td>

                        <x-table.td class="w-3/12 hidden text-left sm:table-cell">
                            {{ $log->created_at->format('Y-m-d') }}
                        </x-table.td>

                        <x-table.td class="p-0" override="class">
                            <x-table.actions :model="$log" />
                        </x-table.td>
                    </x-table.tr>
                @endforeach()


            </x-table.tbody>

        </x-table>

    </x-slot>

</x-layouts.admin>
