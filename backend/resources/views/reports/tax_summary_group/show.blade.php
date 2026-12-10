<x-layouts.admin>
    <x-slot name="title">
        {{ $class->model->name }}
    </x-slot>

    <x-slot name="favorite" title="{{ $class->model->name }}" icon="{{ $class->icon }}" :route="['reports.show', $class->model->id]"></x-slot>

    <x-slot name="buttons">
        <x-link href="{{ url($class->getUrl('print')) }}" target="_blank">
            {{ trans('general.print') }}
        </x-link>

        <x-link href="{{ url($class->getUrl('export')) }}">
            {{ trans('general.export') }}
        </x-link>
    </x-slot>

    <x-slot name="content">
        <div class="my-10">

            @include($class->views['filter'])
            <div class="text-xl">
                {{ trans('demo.reports.from') }}
                @php
                    $report_date = is_array($class->date_range) ? implode(' ' . trans('demo.reports.to') . ' ', $class->date_range) : $class->date_range;
                @endphp
                {{ $report_date }}
            </div>
            <hr>
            <table class="w-full rp-border-collapse">
                <thead>
                    <tr>
                        <th
                            class="border border-slate-300 px-6 py-3 w-1/7 py-1 ltr:text-right rtl:text-left text-purple font-medium text-xs uppercase print-alignment">
                        </th>
                        <th
                            class="border border-slate-300 px-6 py-3 w-1/7 py-1 ltr:text-right rtl:text-left text-purple font-medium text-xs uppercase print-alignment">
                            <b> {{ trans('demo.reports.amount') }} </b>
                        </th>
                        <th
                            class="border border-slate-300 px-6 py-3 w-1/7 py-1 ltr:text-right rtl:text-left text-purple font-medium text-xs uppercase print-alignment">
                            <b> {{ trans('demo.reports.total_vat') }} </b>
                        </th>
                    </tr>
                </thead>
                <tbody></tbody>
                @php
                    $sales_total_amount = isset($class->tableData['sales_tax']) ? collect($class->tableData['sales_tax'])->sum("total_without_tax") : 0;
                    $purchase_total_amount = isset($class->tableData['purchase_tax']) ? collect($class->tableData['purchase_tax'])->sum("total_without_tax") : 0;


                    $sales_tax_amount = isset($class->tableData['sales_tax']) ? collect($class->tableData['sales_tax'])->sum("amount") : 0;
                    $purchase_tax_amount = isset($class->tableData['purchase_tax']) ? collect($class->tableData['purchase_tax'])->sum("amount") : 0;


                    $total_gross_amount = $sales_total_amount - $purchase_total_amount;
                    $total_tax_amount = $sales_tax_amount - $purchase_tax_amount;


                @endphp

                @foreach ($class->tableData as $key => $taxes)
                    <tbody>
                        <tr>
                            <td colspon="3"
                                style="background-color: rgba(128, 128, 128, 0.27);
    text-align: center;"
                                class="border border-slate-300 px-6 py-3 w-1/7 py-1 ltr:text-right rtl:text-left text-purple font-medium text-xs uppercase print-alignment">
                                {{ trans('demo.reports.' . $key) }}</td>
                        </tr>
                    </tbody>
                    @php
                        $total_without_tax = 0;
                        $total_tax = 0;
                    @endphp
                    @foreach ($taxes as $tax)
                        @php
                            $tax_name = json_decode($tax['name'], true);
                            $tax_name = is_array($tax_name) ? $tax_name : [];
                            $tax_name = $tax_name[app()->getLocale()] ?? reset($tax_name);
                            
                            $total_without_tax += $tax['total_without_tax'];
                            $total_tax += $tax['amount'];
                            
                        @endphp

                        <tbody>
                            <tr>
                                <td
                                    class="border border-slate-300 px-6 py-3 w-1/7 py-1 ltr:text-right rtl:text-left text-purple font-medium text-xs uppercase print-alignment">
                                    {{ $tax_name }}
                                </td>
                                <td
                                    class="border border-slate-300 px-6 py-3 w-1/7 py-1 ltr:text-right rtl:text-left text-purple font-medium text-xs uppercase print-alignment">
                                    @money($tax['total_without_tax'], setting('default.currency'), true)
                                </td>
                                <td
                                    class="border border-slate-300 px-6 py-3 w-1/7 py-1 ltr:text-right rtl:text-left text-purple font-medium text-xs uppercase print-alignment">
                                    @money($tax['amount'], setting('default.currency'), true)</td>
                            </tr>
                        </tbody>
                    @endforeach
                    <tbody>
                        <tr>
                            <td colspon="1"
                                style="background-color: rgba(128, 128, 128, 0.27);
    text-align: center;"
                                class="border border-slate-300 px-6 py-3 w-1/7 py-1 ltr:text-right rtl:text-left text-purple font-medium text-xs uppercase print-alignment">
                                {{ trans('demo.reports.total_' . $key) }}</td>
                            <td
                                class="border border-slate-300 px-6 py-3 w-1/7 py-1 ltr:text-right rtl:text-left text-purple font-medium text-xs uppercase print-alignment">
                                @money($total_without_tax, setting('default.currency'), true)
                            </td>
                            <td
                                class="border border-slate-300 px-6 py-3 w-1/7 py-1 ltr:text-right rtl:text-left text-purple font-medium text-xs uppercase print-alignment">
                                @money($total_tax, setting('default.currency'), true)</td>
                        </tr>
                    </tbody>
                @endforeach
                <tbody>
                    <tr>
                        <td colspon="1" style="background-color: rgba(128, 128, 128, 0.27);
    text-align: center;"
                            class="border border-slate-300 px-6 py-3 w-1/7 py-1 ltr:text-right rtl:text-left text-purple font-medium text-xs uppercase print-alignment">
                            {{ trans('demo.reports.gross_vat_value') }}</td>
                        <td
                            class="border border-slate-300 px-6 py-3 w-1/7 py-1 ltr:text-right rtl:text-left text-purple font-medium text-xs uppercase print-alignment">
                            @money($total_gross_amount, setting('default.currency'), true)
                        </td>
                        <td
                            class="border border-slate-300 px-6 py-3 w-1/7 py-1 ltr:text-right rtl:text-left text-purple font-medium text-xs uppercase print-alignment">
                            @money($total_tax_amount, setting('default.currency'), true)</td>
                    </tr>
                </tbody>
            </table>

        </div>
    </x-slot>

    @push('scripts_end')
        <style>
            @media print {

                @page {
                    margin-left: 0.5in;
                    margin-right: 0.5in;
                    margin-top: 0;
                    margin-bottom: 0;
                }

                .hide-print {
                    display: none;
                }
            }
        </style>
        <script>
            const printButton = document.querySelector('a[href*="/print"]');
            printButton.removeAttribute('href');
            printButton.removeAttribute('target');

            if (printButton) {
                printButton.addEventListener('click', function(event) {
                    event.preventDefault(); // Prevent the default behavior of the href attribute
                    printButton.parentElement.classList.add('hide-print');
                    document.getElementById('search-field-3').classList.add('hide-print');
                    document.getElementById('add-to-favorite').classList.add('hide-print');
                    window.print(); // Call the print function
                });
            }
        </script>
    @endpush

    <x-script folder="common" file="reports" />


</x-layouts.admin>
