<x-layouts.admin>
    <x-slot name="title">{{ trans('pos::general.cash_register') }}</x-slot>

    <x-slot name="content">
        <x-index.container>
            <x-index.search search-string="Modules\Pos\Models\CashRegister" />

            <x-table>
                <x-table.thead>
                    <x-table.tr class="flex items-center px-1">
                        <x-table.th
                            class="w-2/12 hidden sm:table-cell">{{ trans('pos::general.user_name') }}</x-table.th>
                        <x-table.th class="w-2/12 hidden sm:table-cell">{{ trans('pos::general.location') }}</x-table.th>
                        <x-table.th class="w-2/12 hidden sm:table-cell">{{ trans('pos::general.total') }}</x-table.th>
                        <x-table.th
                            class="w-2/12 hidden sm:table-cell">{{ trans('pos::general.start_date') }}</x-table.th>
                        <x-table.th class="w-2/12 hidden sm:table-cell">{{ trans('pos::general.end_date') }}</x-table.th>
                        <x-table.th class="w-2/12 hidden sm:table-cell">{{ trans('pos::general.status') }}</x-table.th>
                    </x-table.tr>
                </x-table.thead>
                <x-table.tbody>
                    @foreach ($cashRegisters as $cashRegister)
                    @php
                        $key = 'pos::general.' . $cashRegister->status;
                    @endphp
                        <x-table.tr
                            class="relative flex items-center border-b hover:bg-gray-100 px-1 group transition-[height]">
                            <x-table.td class="w-2/12 hidden truncate sm:table-cell">
                                {{ optional($cashRegister->user)->name ?? '-' }}
                            </x-table.td>
                            <x-table.td class="w-2/12 hidden truncate sm:table-cell">
                                {{ optional($cashRegister->warehouse)->name ?? '-' }}
                            </x-table.td>
                            <x-table.td class="w-2/12 hidden truncate sm:table-cell">
                                {{ $cashRegister->total_close_amount - $cashRegister->totals_amount['refund_amount'] ?? 0 }}
                            </x-table.td>
                            <x-table.td class="w-2/12 hidden truncate sm:table-cell">
                                {{ Carbon\Carbon::parse($cashRegister->created_at)->format('Y-m-d') }}
                            </x-table.td>
                            <x-table.td class="w-2/12 hidden truncate sm:table-cell">
                                {{ Carbon\Carbon::parse($cashRegister->closed_at)->format('Y-m-d') }}
                            </x-table.td>
                            <x-table.td class="w-2/12 hidden truncate sm:table-cell">
                                {{ \Lang::has($key) ? trans($key) : '--' }}
                            </x-table.td>
                        </x-table.tr>
                    @endforeach
                </x-table.tbody>
            </x-table>

            <x-pagination :items="$cashRegisters" />

        </x-index.container>
    </x-slot>

    <x-script folder="pos" file="cash-register" />
</x-layouts.admin>
