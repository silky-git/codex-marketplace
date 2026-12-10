<x-layouts.admin>
    <x-slot name="title">
        {{ trans_choice('general.cash_register', 2) }}
    </x-slot>

    <x-slot name="content">
        <x-index.container>
            <div class="card" id="budgets-module">
                <div>
                    <x-table>
                        <x-table.thead>
                            <x-table.tr class="flex items-center px-1">
                                <x-table.th class="w-2/12 hidden sm:table-cell">{{ trans('general.transaction_number') }}</x-table.th>
                                <x-table.th class="w-2/12 hidden sm:table-cell">{{ trans('general.transaction_amount') }}</x-table.th>
                                <x-table.th class="w-2/12 hidden sm:table-cell">{{ trans('general.transaction_type') }}</x-table.th>
                                <x-table.th class="w-2/12 hidden sm:table-cell">{{ trans('general.document_number') }}</x-table.th>
                                <x-table.th class="w-2/12 hidden sm:table-cell">{{ trans('general.document_status') }}</x-table.th>
                                <x-table.th class="w-2/12 hidden sm:table-cell">{{ trans('general.transaction_paid_at') }}</x-table.th>
                                <x-table.th class="w-2/12 hidden sm:table-cell">{{ trans('general.transaction_contact') }}</x-table.th>
                                <x-table.th class="w-2/12 hidden sm:table-cell">{{ trans('general.transaction_category') }}</x-table.th>
                                <x-table.th class="w-2/12 hidden sm:table-cell">{{ trans('general.transaction_description') }}</x-table.th>
                            </x-table.tr>
                        </x-table.thead>
                        <x-table.tbody>
                            @foreach ($cashRegisterTransactions as $cashRegisterTransaction)
                                <x-table.tr class="relative flex items-center border-b hover:bg-gray-100 px-1 group transition-[height]">
                                    <x-table.td class="w-2/12 hidden truncate sm:table-cell">
                                        {{ optional($cashRegisterTransaction->transaction)->number??'-' }}
                                    </x-table.td>
                                    <x-table.td class="w-2/12 hidden truncate sm:table-cell">
                                        {{ optional($cashRegisterTransaction->transaction)->amount??'-' }}
                                    </x-table.td>
                                    <x-table.td class="w-2/12 hidden truncate sm:table-cell">
                                        {{ optional($cashRegisterTransaction->transaction)->type??'-' }}
                                    </x-table.td>
                                    <x-table.td class="w-2/12 hidden truncate sm:table-cell">
                                        {{ optional($cashRegisterTransaction->document)->document_number??'-' }}
                                    </x-table.td>
                                    <x-table.td class="w-2/12 hidden truncate sm:table-cell">
                                        {{ optional($cashRegisterTransaction->document)->status??'-' }}
                                    </x-table.td>
                                    <x-table.td class="w-2/12 hidden truncate sm:table-cell">
                                        {{ optional($cashRegisterTransaction->document)->paid_at??'-' }}
                                    </x-table.td>
                                    <x-table.td class="w-2/12 hidden truncate sm:table-cell">
                                        {{ optional(optional($cashRegisterTransaction->transaction)->contact)->name??'-' }}
                                    </x-table.td>
                                    <x-table.td class="w-2/12 hidden truncate sm:table-cell">
                                        {{ optional(optional($cashRegisterTransaction->transaction)->category)->name??'-' }}
                                    </x-table.td>
                                    <x-table.td class="w-2/12 hidden truncate sm:table-cell">
                                        {{ optional($cashRegisterTransaction->transaction)->description??'-' }}
                                    </x-table.td>
                                </x-table.tr>
                            @endforeach
                        </x-table.tbody>
                    </x-table>
                </div>
            </div>
        </x-index.container>
    </x-slot>

    <x-script folder="pos" file="cash-register" />
</x-layouts.admin>
