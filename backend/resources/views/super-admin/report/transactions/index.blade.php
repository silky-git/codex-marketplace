@php
   $currancy_code="SAR";
@endphp
<x-layouts.superAdmin>
    <x-slot name="title">
        {{ trans_choice('super-reports.transactions', 2) }}
    </x-slot>
    <x-slot name="buttons">

    </x-slot>
    <x-slot name="content">
        <div class="flex space-x-10 justify-center">
            <div class="text-center py-4 px-7">
                <h1 class="text-blue-700 text-4xl font-black font-extrabold"><x-money :amount="$cashTotal" :currency="$currancy_code" convert /></h1>
                <p class="text-opacity-100 mt-2">{{trans_choice('super-reports.mada_cash_total',2)}}</p>
            </div>
            <div class="text-center py-4 px-7">
                <h1 class="text-blue-700 text-4xl font-black font-extrabold"> <x-money :amount="$madaTotal" :currency="$currancy_code" convert /></h1>
                <p class="text-opacity-100 mt-2">{{trans_choice('super-reports.mada_card_total',2)}}</p>
            </div>

            <div class="text-center py-4 px-7">
                <h1 class="text-blue-700 text-4xl font-black font-extrabold"> <x-money :amount="$cardOffileTotal" :currency="$currancy_code" convert /></h1>
                <p class="text-opacity-100 mt-2">{{trans_choice('super-reports.offile_card_total',2)}}</p>
            </div>

            <div class="text-center py-4 px-7">
                <h1 class="text-blue-700 text-4xl font-black font-extrabold"> <x-money :amount="$cashOffileTotal" :currency="$currancy_code" convert /></h1>
                <p class="text-opacity-100 mt-2">{{trans_choice('super-reports.offile_cash_total',2)}}</p>
            </div>
        </div>

        <x-table>
            <x-table.thead>
                    <x-table.tr class="flex items-center px-1">

                    <x-table.th class="w-6/12 sm:w-3/12">#</x-table.th>

                    <x-table.th class="w-6/12 sm:w-3/12">
                        {{ trans_choice('super-reports.company_name', 1) }}
                    </x-table.th>

                    <x-table.th class="w-6/12 sm:w-3/12">
                        {{ trans_choice('super-reports.payment_type', 1) }}
                    </x-table.th>

                    <x-table.th class="w-6/12 sm:w-3/12">
                        {{ trans_choice('super-reports.made_from', 1) }}
                    </x-table.th>

                    <x-table.th class="w-6/12 sm:w-3/12">
                        {{ trans_choice('super-reports.amount', 1) }}
                    </x-table.th>

                </x-table.tr>
            </x-table.thead>
            <x-table.tbody>

                @foreach ($transactions as $key=>$transaction)
                    <x-table.tr>
                        
                        <x-table.td class="w-6/12 sm:w-3/12">
                            {{ ++$key }}
                        </x-table.td>

                        <x-table.td class="w-6/12 sm:w-3/12">
                          {{ $transaction->company->name }}
                        </x-table.td>

                        <x-table.td class="w-6/12 sm:w-3/12">
                            {{ trans('super-reports.' . $transaction->payment_method) }}
                        </x-table.td>

                        <x-table.td class="w-6/12 sm:w-3/12">
                            {{ trans('super-reports.' . $transaction->created_from) }}
                        </x-table.td>

                        <x-table.td class="w-6/12 sm:w-3/12">
                            {{$transaction->amount }}
                        </x-table.td>

                    </x-table.tr>
                @endforeach
            </x-table.tbody>
        </x-table>

        <x-pagination :items="$transactions" />


    </x-slot>
</x-layouts.superAdmin>
