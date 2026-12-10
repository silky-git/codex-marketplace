<component v-bind:is="component"></component>

<div class="w-full lg:w-12/12 flex items-center mt-12">
    @stack('summary_overdue_start')
        <div class="w-full lg:w-1/3 text-center">
            <div class="text-2xl text-text-dark mb-3">
                <x-money amount="{{ $totalPayment }}" currency="{{ setting('default.currency') }}" convert />
            </div>
            <span class="text-gray-700">
                {{ trans('payroll::general.total', ['type' => trans('invoices.payments')]) }}
            </span>
        </div>
    @stack('summary_overdue_end')

    @stack('summary_open_start')
        <div class="w-full lg:w-1/3 text-center">
            <div class="text-2xl text-text-dark mb-3">
                <x-money amount="{{ $totalBenefit }}" currency="{{ setting('default.currency') }}" convert />
            </div>
            <span class="text-gray-700">
                {{ trans('payroll::general.total', ['type' => trans_choice('payroll::general.benefits', 1)]) }}
            </span>
        </div>
    @stack('summary_open_end')

    @stack('summary_paid_start')
        <div class="w-full lg:w-1/3 text-center">
            <div class="text-2xl text-text-dark mb-3">
                <x-money amount="{{ $totalDeduction }}" currency="{{ setting('default.currency') }}" convert />
            </div>
            <span class="text-gray-700">
                {{ trans('payroll::general.total', ['type' => trans_choice('payroll::general.deductions', 1)]) }}
            </span>
        </div>
    @stack('summary_paid_end')
</div>

<div class="form-body__desc border-b-2 border-gray-200 mt-10 flex items-center">
    <h2 class="lg:text-lg mb-3">
        {{ trans('payroll::employees.payment_histories') }}
    </h2>
</div>

<div class="sm:col-span-12">
    @if ($payments->count())
        <x-table>
            <x-table.thead>
                <x-table.tr class="flex items-center px-1">
                    <x-table.th class="w-2/12 hidden sm:table-cell">
                        {{ trans('general.date') }}
                    </x-table.th>

                    <x-table.th class="w-2/12 hidden sm:table-cell">
                        {{ trans('general.name') }}
                    </x-table.th>

                    <x-table.th class="w-2/12 hidden sm:table-cell">
                        {{ trans('payroll::general.total', ['type' => trans_choice('payroll::general.benefits', 1)]) }}
                    </x-table.th>

                    <x-table.th class="w-2/12 hidden sm:table-cell">
                        {{ trans('payroll::general.total', ['type' => trans_choice('payroll::general.deductions', 1)]) }}
                    </x-table.th>

                    <x-table.th class="w-2/12 hidden sm:table-cell">
                        {{ trans_choice('payroll::general.salaries', 1) }}
                    </x-table.th>

                    <x-table.th class="w-2/12 hidden sm:table-cell">
                        {{ trans_choice('general.totals', 1) }}
                    </x-table.th>
                </x-table.tr>
            </x-table.thead>

            <x-table.tbody>
                @foreach($payments as $payment)
                        <x-table.tr>
                            <x-table.td class="w-2/12 hidden sm:table-cell">
                                <x-date date="{{ $payment->run_payroll->payment_date }}" />
                            </x-table.td>

                            <x-table.td class="w-2/12 hidden sm:table-cell">
                                {{ $payment->run_payroll->name }}
                            </x-table.td>

                            <x-table.td class="w-2/12 hidden sm:table-cell">
                                <x-money amount="{{ $payment->benefit }}" currency="{{ $payment->run_payroll->currency_code }}" convert />
                            </x-table.td>

                            <x-table.td class="w-2/12 hidden sm:table-cell">
                                <x-money amount="{{ $payment->deduction }}" currency="{{ $payment->run_payroll->currency_code }}" convert />
                            </x-table.td>

                            <x-table.td class="w-2/12 hidden sm:table-cell">
                                <x-money amount="{{ $payment->salary }}" currency="{{ $payment->run_payroll->currency_code }}" convert />
                            </x-table.td>

                            <x-table.td class="w-2/12 hidden sm:table-cell">
                                <x-money amount="{{ $payment->total }}" currency="{{ $payment->run_payroll->currency_code }}" convert />
                            </x-table.td>
                        </x-table.tr>
                    @endforeach
                </x-table.tbody>
        </x-table>
    @else
        <x-show.no-records :url="route('payroll.pay-calendars.create')" :text-action="trans('general.title.new', ['type' => trans_choice('payroll::general.pay_calendars', 1)])" image="modules/Payroll/Resources/assets/img/empty-pay-calendar.png" :description="trans('payroll::general.no_records.employee')" />
    @endif
</div>

<div class="flex mt-12">
    <div class="w-6/12 mr-3">
        <div class="border-b-2 border-gray-200 mb-2 grid gap-2 grid-cols-2 items-center">
            <h2 class="lg:text-lg mb-3">
                {{ trans_choice('payroll::general.benefits', 1) }}
            </h2>

            <div class="flex justify-end mb-3">
                <x-button
                    type="button"
                    id="button-benefit"
                    class="relative bg-green hover:bg-green-700 text-white px-2 py-1 text-base rounded-lg disabled:bg-green-100"
                    override="class"
                    @click="onBenefit('{{ $employee->id }}', '{{ trans_choice('payroll::general.benefits', 1) }}')"
                >
                    <span>{{ trans('general.add_new') }}</span>
                </x-button>
            </div>
        </div>

        @include('payroll::partials.employee.benefit.show')
    </div>

    <div class="w-6/12 ml-3">
        <div class="form-body__desc border-b-2 border-gray-200 mb-4 grid gap-2 grid-cols-2 items-center">
            <h2 class="lg:text-lg mb-3">
                {{ trans_choice('payroll::general.deductions', 1) }}
            </h2>

            <div class="flex justify-end mb-3">
                <x-button
                    type="button"
                    id="button-deductions"
                    class="relative bg-green hover:bg-green-700 text-white px-2 py-1 text-base rounded-lg disabled:bg-green-100"
                    override="class"
                    @click="onDeduction('{{ $employee->id }}', '{{ trans_choice('payroll::general.deductions', 1) }}')"
                >
                    <span>{{ trans('general.add_new') }}</span>
                </x-button>
            </div>
        </div>

        @include('payroll::partials.employee.deduction.show')
    </div>
</div>

<component v-bind:is="benefit_html"></component>
<component v-bind:is="edit_benefit_html"></component>
<component v-bind:is="show_benefit_html"></component>
<component v-bind:is="deduction_html"></component>
<component v-bind:is="edit_deduction_html"></component>
<component v-bind:is="show_deduction_html"></component>

