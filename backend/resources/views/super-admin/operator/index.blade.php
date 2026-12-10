<x-layouts.superAdmin>
    <x-slot name="title">
        {{ trans_choice('operator.name', 2) }}
    </x-slot>
    <x-slot name="buttons">
        <x-link href="{{ route('super_admin.operator.create') }}" kind="primary">
            {{ trans('operator.new') }}
        </x-link>
    </x-slot>
    
    <x-slot name="content">
        <x-table>

            <x-table.thead>

                <x-table.tr class="flex items-center px-1">

                    <x-table.th class="pr-16">
                        id
                    </x-table.th>

                    <x-table.th class="w-6/12 sm:w-3/12">
                        {{ trans_choice('operator.name', 1) }}
                    </x-table.th>

                    {{-- <x-table.th class="w-6/12 sm:w-3/12">
                        {{ trans('operator.companies') }}
                    </x-table.th> --}}

                    <x-table.th class="w-6/12 sm:w-3/12">
                    </x-table.th>

                </x-table.tr>

            </x-table.thead>

            <x-table.tbody>

                @php $count=0; @endphp

                @foreach ($operators as $operator)
                    <x-table.tr>

                        <x-table.td class="pr-16">
                            {{ $operator->id }}
                        </x-table.td>

                        <x-table.td class="w-6/12 sm:w-3/12">
                            
                            {{ $operator->name }}

                            @if (!$operator->enabled)
                                <x-index.disable text="{{ trans_choice('operator.name', 1) }}" />
                            @endif
                        </x-table.td>

                        {{-- <x-table.td class="w-6/12 sm:w-3/12">
                            {{ $operator->companies->count() }}
                        </x-table.td> --}}

                        <x-table.td kind="action">
                            <x-table.actions :model="$operators" />
                        </x-table.td>

                    </x-table.tr>
                @endforeach

            </x-table.tbody>
        </x-table>


        <x-pagination :items="$operators" />

        <x-script folder="superadmin" file="operators" />

    </x-slot>
</x-layouts.superAdmin>
