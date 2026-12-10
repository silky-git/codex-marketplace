<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('payroll::general.run_payrolls', 2) }}</x-slot>

    <x-slot name="favorite"
        title="{{ trans_choice('payroll::general.run_payrolls', 2) }}"
        icon="groups"
        route="payroll.run-payrolls.index"
    ></x-slot>

    <x-slot name="buttons">
        @can('create-payroll-run-payrolls')
            <x-link href="{{ route('import.create', ['payroll', 'run-payrolls']) }}">
                {{ trans('import.import') }}
            </x-link>
        @endcan

        <x-link href="{{ route('payroll.run-payrolls.export', request()->input()) }}">
            {{ trans('general.export') }}
        </x-link>
    </x-slot>

    <x-slot name="content">
        @if ($payrolls->count() || request()->get('search', false))
            <x-index.container>
                <x-index.search
                    search-string="Modules\Payroll\Models\RunPayroll\RunPayroll"
                    bulk-action="Modules\Payroll\BulkActions\RunPayrolls"
                />

                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">
                            <x-table.th class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                <x-index.bulkaction.all />
                            </x-table.th>

                            <x-table.th class="w-6/12 sm:w-3/12">
                                <x-slot name="first">
                                    <x-sortablelink column="payment_date" title="{{ trans_choice('payroll::run-payrolls.payment_date', 1) }}" />
                                </x-slot>
                                <x-slot name="second">
                                    <x-sortablelink column="name" title="{{ trans_choice('general.numbers', 1) }}" />
                                </x-slot>
                            </x-table.th>

                            <x-table.th class="w-6/12 sm:w-3/12">
                                <x-slot name="first">
                                    <x-sortablelink column="from_date" title="{{ trans('payroll::run-payrolls.from_date') }}" />
                                </x-slot>
                                <x-slot name="second">
                                    <x-sortablelink column="to_date" title="{{ trans('payroll::run-payrolls.to_date') }}" />
                                </x-slot>
                            </x-table.th>

                            <x-table.th class="w-2/12 hidden sm:table-cell">
                                {{ trans_choice('payroll::general.employees', 2) }}
                            </x-table.th>

                            <x-table.th class="w-2/12 hidden sm:table-cell">
                                <x-sortablelink column="status" title="{{ trans_choice('general.statuses', 1) }}" />
                            </x-table.th>

                            <x-table.th class="w-2/12 hidden sm:table-cell">
                                <x-sortablelink column="amount" title="{{ trans('general.amount') }}" />
                            </x-table.th>
                        </x-table.tr>
                    </x-table.thead>

                    <x-table.tbody>
                        @foreach($payrolls as $item)
                            <x-table.tr href="{{ route('payroll.run-payrolls.edit', $item->id) }}" data-table-list class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                                <x-table.td class="ltr:pr-6 rtl:pl-6 hidden sm:table-cell" override="class">
                                    <x-index.bulkaction.single id="{{ $item->id }}" name="{{ $item->name }}" />
                                </x-table.td>

                                <x-table.td class="w-6/12 sm:w-3/12 truncate">
                                    <x-slot name="first" class="flex items-center font-bold" override="class">
                                        <x-date date="{{ $item->payment_date }}" />
                                    </x-slot>
                                    <x-slot name="second" class="font-normal truncate" override="class">
                                        {{ $item->name }}
                                    </x-slot>
                                </x-table.td>

                                <x-table.td class="w-6/12 sm:w-3/12 truncate">
                                    <x-slot name="first" class="flex items-center font-bold" override="class">
                                        <x-date date="{{ $item->from_date }}" />
                                    </x-slot>
                                    <x-slot name="second" class="font-normal truncate" override="class">
                                        <x-date date="{{ $item->to_date }}" />
                                    </x-slot>
                                </x-table.td>

                                <x-table.td class="w-2/12 hidden truncate sm:table-cell">
                                    {{ $item->employees->count() }}
                                </x-table.td>

                                <x-table.td class="w-2/12 hidden text-left sm:table-cell">
                                    <span class="px-2.5 py-1 text-xs font-medium rounded-xl {{ $item->status_label['bg'] }} {{ $item->status_label['text'] }}">
                                        {{ trans('payroll::run-payrolls.status.' . $item->status) }}
                                    </span>
                                </x-table.td>

                                <x-table.td class="w-2/12 hidden text-left sm:table-cell">
                                    <x-money amount="{{ $item->amount }}" currency="{{ $item->currency_code }}" convert />
                                </x-table.td>

                                <x-table.td class="p-0" override="class">
                                    <x-table.actions :model="$item" />
                                </x-table.td>
                            </x-table.tr>
                        @endforeach
                    </x-table.tbody>
                </x-table>

                <x-pagination :items="$payrolls" />
            </x-index.container>
        @else
            <x-empty-page group="payroll" page="run-payrolls" docs-category="hr" hide-button-create="true" />
        @endif
    </x-slot>

    <x-script folder="run-payrolls" file="run-payrolls" />

</x-layouts.admin>
