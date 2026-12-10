<x-layouts.admin>
    <x-slot name="title">
        {{ trans_choice('inventory::qualitymeasures.name', 1) }}
    </x-slot>

    <x-slot name="buttons">
        <x-link href="{{ route('inventory.quality-measures.create') }}" kind="custom" class="{{ theme_btn_primary() }}">
            {{ trans('general.title.new', ['type' => trans_choice('inventory::qualitymeasures.name', 1)]) }}
        </x-link>
    </x-slot>

    <x-slot name="content">

        @if (isset($qualityMeasures))
            <x-table>
                <x-table.thead>
                    <x-table.tr class="flex items-center px-1">

                        <x-table.th class="w-6/12 sm:w-3/12">
                            {{ trans_choice('inventory::qualitymeasures.code', 1) }}
                        </x-table.th>

                        <x-table.th class="w-6/12 sm:w-3/12">
                            {{ trans_choice('inventory::general.items', 1) }}
                        </x-table.th>

                        <x-table.th class="w-6/12 sm:w-3/12">
                            {{ trans_choice('general.batch_number', 1) }}
                        </x-table.th>

                        <x-table.th class="w-6/12 sm:w-3/12">
                            {{ trans_choice('inventory::qualitymeasures.result', 1) }}
                        </x-table.th>

                        <x-table.th class="w-6/12 sm:w-3/12">
                            {{ trans_choice('inventory::qualitymeasures.note', 1) }}
                        </x-table.th>

                    </x-table.tr>
                </x-table.thead>
                <x-table.tbody>

                    @foreach ($qualityMeasures as $qualityMeasure)
                        <x-table.tr>

                            <x-table.td class="w-6/12 sm:w-3/12">
                                {{ $qualityMeasure->code }}
                            </x-table.td>

                            <x-table.td class="w-6/12 sm:w-3/12">
                                <a href="{{ url(company_id() . '/inventory/items/' . $qualityMeasure->item_id) }}">
                                    {{ $qualityMeasure->item->name }}
                                </a>
                            </x-table.td>

                            <x-table.td class="w-6/12 sm:w-3/12">
                                <a href="{{ url(company_id() . '/inventory/batches/' . $qualityMeasure->batch_id) }}">
                                    {{ $qualityMeasure?->batch?->number }}
                                </a>
                            </x-table.td>

                            <x-table.td class="w-6/12 sm:w-3/12">
                                {{ $qualityMeasure->result
                                    ? __('inventory::qualitymeasures.passed')
                                    : __('inventory::qualitymeasures.failed') }}
                            </x-table.td>

                            <x-table.td class="w-6/12 sm:w-3/12">
                                {{ $qualityMeasure->note }}
                            </x-table.td>
                        </x-table.tr>
                    @endforeach
                </x-table.tbody>
            </x-table>
            <x-pagination :items="$qualityMeasures" />
        @else
            <x-empty-data />
        @endif

    </x-slot>
</x-layouts.admin>
