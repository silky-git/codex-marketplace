@php
    $currancy_code="SAR";
@endphp
<x-layouts.admin>
    <x-slot name="title">
        {{ trans_choice('zatca::general.Invoices', 1) }}
    </x-slot>
    <x-slot name="buttons">

    </x-slot>
    <x-slot name="content">

        @if(isset($data))
          <x-table>
            <x-table.thead>
                <x-table.tr class="flex items-center px-1">

                    <x-table.th class="w-6/12 sm:w-3/12">#</x-table.th>

                    <x-table.th class="w-6/12 sm:w-3/12">
                        {{ trans_choice('zatca::general.Invoices-Link', 1) }}
                    </x-table.th>

                    <x-table.th class="w-6/12 sm:w-3/12">
                        {{ trans_choice('zatca::general.Invoices-status', 1) }}
                    </x-table.th>

                    <x-table.th class="w-6/12 sm:w-3/12">
                        {{ trans_choice('zatca::general.Invoices-Type', 1) }}
                    </x-table.th>

                    <x-table.th class="w-6/12 sm:w-3/12">
                        {{ trans_choice('general.issue_date', 1) }}
                    </x-table.th>

                </x-table.tr>
            </x-table.thead>
            <x-table.tbody>

                @foreach ($data as $key=>$single)
                    <x-table.tr>

                        <x-table.td class="w-6/12 sm:w-3/12">
                            {{ ++$key }}
                        </x-table.td>

                        <x-table.td class="w-6/12 sm:w-3/12">
                            <a href="{{url(company_id().'/sales/invoices/'.$single->document_id)}}">   {{ trans_choice('zatca::general.Invoices-Link', 1) }}</a>
                        </x-table.td>

                        <x-table.td class="w-6/12 sm:w-3/12">
                            {{ $single->status }}
                        </x-table.td>

                        <x-table.td class="w-6/12 sm:w-3/12">
                            {{ $single->invoice_type }}
                        </x-table.td>

                        <x-table.td class="w-6/12 sm:w-3/12">
                            {{ date('Y-m-d h:i:s A', strtotime($single->created_at)) }}
                        </x-table.td>
                    </x-table.tr>
                @endforeach
            </x-table.tbody>
        </x-table>
          <x-pagination :items="$data" />
       @else
            <x-empty-data />
        @endif

    </x-slot>
</x-layouts.admin>
