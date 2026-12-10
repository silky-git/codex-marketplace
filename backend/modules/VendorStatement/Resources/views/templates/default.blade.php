<div class="row">
    <div class="col-100">
        <div class="text text-dark">
            <h3>
                {{ trans('vendor-statement::general.statement') }}
            </h3>
        </div>
    </div>
</div>

<div class="row border-bottom-1">
    <div class="col-58">
        <div class="text">
            @stack('company_logo_start')
            <img class="d-logo w-image" src="{{ $logo }}" alt="{{ setting('company.name') }}"/>
            @stack('company_logo_end')
        </div>
    </div>

    <div class="col-42">
        <div class="text right-column">
            @stack('company_details_start')
            @if ($textDocumentSubheading)
                <p class="text-normal font-semibold">
                    {{ $textDocumentSubheading }}
                </p>
            @endif
            @if (!$hideCompanyDetails)
                @if (!$hideCompanyName)
                    <p>{{ setting('company.name') }}</p>
                @endif

                @if (!$hideCompanyAddress)
                    <p>
                        {!! nl2br(setting('company.address')) !!}
                        {!! $document->company->location !!}
                    </p>
                @endif

                @if (!$hideCompanyTaxNumber)

                    @if (setting('company.tax_number'))
                        <p>
                            {{ trans('general.tax_number') }}: {{ setting('company.tax_number') }}
                        </p>
                    @endif

                @endif

                @if (!$hideCompanyPhone)

                    @if (setting('company.phone'))
                        <p>
                            {{ setting('company.phone') }}
                        </p>
                    @endif

                @endif

                @if (!$hideCompanyEmail)
                    <p class="small-text">{{ setting('company.email') }}</p>
                @endif
            @endif
            @stack('company_details_end')
        </div>
    </div>
</div>
<div class="text-center mb-3">
    <h1>{{ trans('vendor-statement::general.template.statementOf') }}</h1>
    <div>
        {{ $dateFrom }}
        {{ trans('vendor-statement::general.template.todate') }}
        {{ $dateUntil }}
    </div>
</div>
<div class="row ">
    <div class="w-2/5 align-top inline-block">
        <div class="text p-index-left">
            @if (! $hideContactInfo)
                <p class="text-semibold mb-0">{{ trans($textContactInfo) }}</p>
            @endif

            @stack('name_input_start')
            @if (!$hideContactName)
                <p>{{ $vendor->name }}</p>
            @endif
            @stack('name_input_end')

            @stack('address_input_start')
            @if (!$hideContactAddress)
                <p>
                    {!! nl2br($vendor->address) !!}
                    <br>
                    {!! $vendor->location !!}
                </p>
            @endif
            @stack('address_input_end')

            @stack('tax_number_input_start')
            @if (!$hideContactTaxNumber)
                @if ($vendor->tax_number)
                    <p>
                        <span class="text-medium text-default">
                            {{ trans('general.tax_number') }}:
                        </span>
                        {{ $vendor->tax_number }}
                    </p>
                @endif
            @endif
            @stack('tax_number_input_end')

            @stack('phone_input_start')
            @if (!$hideContactPhone)
                @if ($vendor->phone)
                    <p>
                        {{ $vendor->phone }}
                    </p>
                @endif
            @endif
            @stack('phone_input_end')

            @stack('email_start')
            @if (!$hideContactEmail)
                <p class="small-text">
                    {{ $vendor->email }}
                </p>
            @endif
            @stack('email_input_end')
        </div>
    </div>
    <div class="inline-block w-1/5"></div>
    <div class="w-2/5 align-top inline-block float-right">
        <div class="text p-index-right">
            <h3 class="font-semibold mb-2">{{ trans('vendor-statement::general.template.accountSummary') }}</h3>
            <div class="">
                <div class="mb-2">
                    <div class="w-2/5 align-top inline-block">{{ trans('vendor-statement::general.template.openingBalance') }}</div>
                    <div class="w-2/5 align-top inline-block text-right">{{ money($summary['opening_balance'], setting('default.currency'), true) }} </div>
                </div>
                <div class="mb-2">
                    <div class="w-2/5 align-top inline-block">{{ trans('vendor-statement::general.template.invoiceAmount') }}</div>
                    <div class="w-2/5 align-top inline-block text-right">{{ money($summary['total_value'], setting('default.currency'), true) }} </div>
                </div>
                <div class="mb-2">
                    <div class="w-2/5 align-top inline-block">{{ trans('vendor-statement::general.template.amountPaid') }}</div>
                    <div class="w-2/5 align-top inline-block text-right">{{ money($summary['total_paid'], setting('default.currency'), true) }} </div>
                </div>
                <div class="mb-2">
                    <div class="w-2/5 align-top inline-block">{{ trans('vendor-statement::general.template.closingBalance') }}</div>
                    <div class="w-2/5 align-top inline-block text-right">{{ money($summary['closing_balance'], setting('default.currency'), true) }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="w-full mt-4">
    <table class="w-full rp-border-collapse">
        <thead>
            <tr class="border">
                <th class="w-1/6 text-left rtl:text-right text-purple  text-xs">
                    {{ trans('general.date') }}
                </th>
                <th class="w-2/6 text-left rtl:text-right text-purple  text-xs">
                    {{ trans('vendor-statement::general.template.document') }}
                </th>
                <th class="w-1/6 text-right rtl:text-left text-purple  text-xs">
                    {{ trans('vendor-statement::general.template.value') }}
                </th>
                <th class="w-1/6 text-right rtl:text-left text-purple  text-xs">
                    {{ trans('vendor-statement::general.template.paid') }}
                </th>
                <th class="w-1/6 text-right rtl:text-left text-purple  text-xs">
                    {{ trans('vendor-statement::general.template.balance') }}
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="w-1/6 text-left rtl:text-right text-purple  text-xs">
                    {{ setting('vendor-statement.dateFrom') }}
                </td>
                <td class="w-2/6 text-left rtl:text-right text-purple  text-xs">
                    {{ trans('vendor-statement::general.template.openingBalance') }}
                </td>
                <td class="w-1/6 text-right rtl:text-left text-purple  text-xs">
                    -
                </td>
                <td class="w-1/6 text-right rtl:text-left text-purple  text-xs">
                    -
                </td>
                <td class="w-1/6 text-right rtl:text-left text-purple  text-xs">
                    {{ money($summary['opening_balance'], setting('default.currency'), true) }}
                </td>
            </tr>
            @foreach ($items as $item)
                <tr>
                    <td class="w-1/6 text-left rtl:text-right text-purple  text-xs">
                        {{ date($item['date']) }}
                    </td>
                    <td class="w-2/6 text-left rtl:text-right text-purple  text-xs">
                        {{ $item['document_number'] }}
                    </td>
                    <td class="w-1/6 text-right rtl:text-left text-purple  text-xs">
                        {{ $item['amount_value'] ? money($item['amount_value'], $item['currency_code'], true) : '-'}}
                    </td>
                    <td class="w-1/6 text-right rtl:text-left text-purple  text-xs">
                        {{ $item['amount_paid'] ? money($item['amount_paid'], $item['currency_code'], true) : '-'}}
                    </td>
                    <td class="w-1/6 text-right rtl:text-left text-purple  text-xs">
                        {{ money($item['balance_after'], $item['currency_code'], true) }}
                    </td>
                </tr>
            @endforeach
            <tr>
                <td class="w-1/6 text-left rtl:text-right text-purple font-semibold text-xs">
                    {{ trans('vendor-statement::general.template.total') }}
                </td>
                <td class="w-2/6 text-left rtl:text-right text-purple font-semibold text-xs">

                </td>
                <td class="w-1/6 text-right rtl:text-left text-purple font-semibold text-xs">
                    {{ money($summary['total_value'], setting('default.currency'), true) }}
                </td>
                <td class="w-1/6 text-right rtl:text-left text-purple font-semibold text-xs">
                    {{ money($summary['total_paid'], setting('default.currency'), true) }}
                </td>
                <td class="w-1/6 text-right rtl:text-left text-purple font-semibold text-xs">
                    {{ money($summary['closing_balance'], setting('default.currency'), true) }}
                </td>
            </tr>
        </tbody>
    </table>
</div>

