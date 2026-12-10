<x-layouts.admin>
    <x-slot name="title">
        {{ trans_choice('general.currency_rates', 2) }}
    </x-slot>

    <x-slot name="content">
        <x-index.container>
            <x-form id="currency" route="currencies.liveCurrency.rate.store">
                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">
                            <x-table.th class="w-6/12">
                                <x-sortablelink column="name" title="{{ trans('general.default_currency') }}" />
                            </x-table.th>
                        </x-table.tr>
                    </x-table.thead>

                    <x-table.thead style="background:#f2f4f3">
                        <x-table.tr class="flex items-center px-1">
                            <x-table.th class="w-6/12">
                                <x-sortablelink column="code" title="{{ trans('currencies.code') }}" />
                            </x-table.th>

                            <x-table.th class="w-6/12">
                                <x-sortablelink column="rate" title="{{ trans('currencies.rate') }}" />
                            </x-table.th>
                        </x-table.tr>
                    </x-table.thead>

                    <x-table.tbody style="margin-bottom: 50px;">
                        <x-table.tr>
                            <x-table.td class="w-6/12">
                                {{setting('default.currency')}}
                            </x-table.td>

                            <x-table.td class="w-6/12">
                                1
                            </x-table.td>
                        </x-table.tr>
                    </x-table.tbody>

                    <x-table.tbody>
                        @foreach($otherCurrencyRates as $code => $rate)
                            <x-table.tr>
                                <x-table.td class="w-6/12">
                                    {{ $code }}
                                </x-table.td>

                                <x-table.td class="w-6/12">
                                    {{ $rate }}
                                </x-table.td>
                            </x-table.tr>
                        @endforeach
                    </x-table.tbody>
                </x-table>

                <x-form.section>
                    <x-slot name="foot">
                        <x-form.buttons cancel-route="currencies.index" />
                    </x-slot>
                </x-form.section>
            </x-form>
        </x-index.container>
    </x-slot>

    <x-script folder="settings" file="currencies" />
</x-layouts.admin>
