<div class="print-template">
    <div class="row">
        <div class="col-100">
            <div class="text text-dark text-center my-2">
                <h3>
                    @if($document->type == 'invoice')
                        @if($lang == 'ar-SA')
                            <span>{{ trans('invoices.title') }} <br> <sup> {{ trans('invoices.title', [], 'en-GB') }} </sup></span>
                        @else
                            <span>{{ trans('invoices.title') }} <br> <sup> {{ trans('invoices.title', [], 'ar-SA')  }} </sup></span>
                        @endif
                    @else
                        {{ $textDocumentTitle }}
                    @endif
                </h3>
            </div>
        </div>
    </div>

    <div class="row flex justify-between border-bottom-1 py-2 ">

        <div class="col-33">
            <div class="text px-4 mb-2 {{app()->getLocale()=='ar-SA'?' text-right':' text-left '}}">
                @stack('company_details_start')
                @if ($textDocumentSubheading)
                    <p class="text-normal font-semibold">
                        {{ $textDocumentSubheading }}
                    </p>
                @endif

                @if (! $hideCompanyDetails)
                    @if (! $hideCompanyName)
                        <p>{{ setting('company.name') }}</p>
                    @endif

                    @if (! $hideCompanyAddress)
                        <p>
                            {!! nl2br(setting('company.address')) !!}
                            {!! $document->company->location !!}
                        </p>
                    @endif

                    @if (! $hideCompanyTaxNumber)
                        @if (setting('company.tax_number'))
                            <p>
                                <span class="text-default">
                                    {{ trans('general.tax_number') }}:
                                </span>
                                {{ setting('company.tax_number') }}
                            </p>
                        @endif
                    @endif

                    @if (!empty(setting('company.cr_number')))
                        <p>
                            <span class="text-default">
                                {{ trans('general.cr_name') }}:
                            </span>
                            {{ setting('company.cr_number') }}
                        </p>
                    @endif

                    @if (! $hideCompanyPhone)
                        @if (setting('company.phone'))
                            <p>
                                {{ setting('company.phone') }}
                            </p>
                        @endif
                    @endif

                    @if (! $hideCompanyEmail)
                        <p class="small-text">
                            {{ setting('company.email') }}
                        </p>
                    @endif
                @endif
                @stack('company_details_end')
            </div>
        </div>

        <div class="col-33">
            <div class="text text-center">
                @if($document->type == 'invoice' || $document->type == 'bill' || $document->type =='credit-note' || $document->type =='pos-order' || $document->type =='debit-note' || $document->type =='purchase-order' || $document->type =='estimate' || $document->type =='sales-order' || $document->type == 'sales-debit-note')
                    @if($document->type != 'sales-order' || $document->type != 'purchase-order' || $document->type != 'estimate')
                        <div class="my-auto ">
                            <div class="mt-1">
                                <img src="data:image/svg+xml;base64,{!! base64_encode(QrCode::size(150)->generate($document->ZATCAQrCodeString))!!}"  width="150" height="150" class="mx-auto" />
                            </div>
                        </div>
                    @endif
                @endif
            </div>
        </div>

        <div class="col-33">
            <div class="text {{app()->getLocale()=='ar-SA'?' text-left':' text-right '}}">
                @stack('company_logo_start')
                @if (! $hideCompanyLogo)
                    @if (!empty($document->contact->logo) && !empty($document->contact->logo->id))
                        <img  class="" style="width:105px" src="{{ $logo }}" alt="{{ $document->contact_name }}"/>
                    @elseif(setting('company.logo'))
                        <img  class="" style="width:155px" src="{{ $document->company->image_url }}" alt="{{ setting('company.name') }}" />
                    @else
                        <img  class="" style="width:105px" src="{{ $document->company->image_url }}" alt="{{ setting('company.name') }}" />
                    @endif
                @endif
                @stack('company_logo_end')
            </div>
        </div>

    </div>

    <div class="row mt-2">
        <div class="col-33">
            <div class="invoice-classic-line mb-1 mt-4" style="background-color:{{ $backgroundColor }};"></div>
            <div class="invoice-classic-line" style="background-color:{{ $backgroundColor }};"></div>
        </div>

        <div class="col-33">
            <div class="invoice-classic-frame ml-1 mt-1" style="border: 1px solid {{ $backgroundColor }}">
                <div class="invoice-classic-inline-frame text-center" style="border: 1px solid {{ $backgroundColor }}">
                    @stack('invoice_number_input_start')
                    @if (! $hideDocumentNumber)
                        <div class="text small-text mt-classic">
                            <span>
                                @if($lang == 'ar-SA')
                                    <span>{{ trans($textDocumentNumber) }} <br> <sup> {{ trans($textDocumentNumber, [], 'en-GB') }} </sup></span>
                                @else
                                    <span>{{ trans($textDocumentNumber) }} <br> <sup> {{ trans($textDocumentNumber, [], 'ar-SA')  }} </sup></span>
                                @endif
                            </span>

                            <br>

                            {{ $document->document_number }}
                        </div>
                    @endif
                    @stack('invoice_number_input_end')
                </div>
            </div>
        </div>

        <div class="col-33">
            <div class="invoice-classic-line mb-1 mt-4" style="background-color:{{ $backgroundColor }};"></div>
            <div class="invoice-classic-line" style="background-color:{{ $backgroundColor }};"></div>
        </div>
    </div>

    <div class="row">
        <div class="col-60">
            <div class="text p-index-left">
                @if (! $hideContactInfo)
                    <p class=" mb-0">
                        @if($lang == 'ar-SA')
                            <span>{{ trans('general.'.strtolower($textDocumentTitle).'_to') }} <br> <sup> {{ trans('general.'.strtolower($textDocumentTitle).'_to', [], 'en-GB') }} </sup></span>
                        @else
                            <span>{{ trans('general.'.strtolower($textDocumentTitle).'_to') }} <br> <sup> {{ trans('general.'.strtolower($textDocumentTitle).'_to', [], 'ar-SA')  }} </sup></span>
                        @endif
                    </p>
                @endif

                @stack('name_input_start')
                    @if (! $hideContactName)
                        <p>
                            {{ $document->contact_name }}
                        </p>
                    @endif
                @stack('name_input_end')

                @stack('address_input_start')
                    @if (! $hideContactAddress)
                        <p>
                            {!! nl2br($document->contact_address) !!}
                            <br>
                            {!! $document->contact_location !!}
                        </p>
                    @endif
                @stack('address_input_end')

                @stack('tax_number_input_start')
                    @if (! $hideContactTaxNumber)
                        @if ($document->contact_tax_number)
                            <p>
                                <span class="text-default">
                                    {{ trans('general.tax_number') }}:
                                </span>
                                {{ $document->contact_tax_number }}
                            </p>
                        @endif
                    @endif
                @stack('tax_number_input_end')

                @stack('phone_input_start')
                    @if (! $hideContactPhone)
                        @if ($document->contact_phone)
                            <p>
                                {{ $document->contact_phone }}
                            </p>
                        @endif
                    @endif
                @stack('phone_input_end')

                @stack('email_start')
                    @if (! $hideContactEmail)
                        <p class="small-text">
                            {{ $document->contact_email }}
                        </p>
                    @endif
                @stack('email_input_end')
            </div>
        </div>

        <div class="col-40">
            <div class="text p-index-right">
                @stack('order_number_input_start')
                    @if (! $hideOrderNumber)
                        @if ($document->order_number)
                            <p class="mb-0">
                                <span class="spacing">
                                    @if($lang == 'ar-SA')
                                        <span>{{ trans($textOrderNumber) }} <br> <sup> {{ trans($textOrderNumber, [], 'en-GB') }} </sup></span>
                                    @else
                                        <span>{{ trans($textOrderNumber) }} <br> <sup> {{ trans($textOrderNumber, [], 'ar-SA')  }} </sup></span>
                                    @endif
                                </span>

                                <span class="float-right spacing">
                                    {{ $document->order_number }}
                                </span>
                            </p>
                        @endif
                    @endif
                @stack('order_number_input_end')

                @stack('issued_at_input_start')
                    @if (! $hideIssuedAt)
                        <p class="mb-0">
                            <span class="spacing">
                                @if($lang == 'ar-SA')
                                    <span>{{ trans($textIssuedAt) }} <br> <sup> {{ trans($textIssuedAt, [], 'en-GB') }} </sup></span>
                                @else
                                    <span>{{ trans($textIssuedAt) }} <br> <sup> {{ trans($textIssuedAt, [], 'ar-SA')  }} </sup></span>
                                @endif
                            </span>

                            <span class="mx-2 spacing">
                                @date($document->issued_at)
                            </span>
                        </p>
                    @endif
                @stack('issued_at_input_end')

                @stack('due_at_input_start')
                    @if (! $hideDueAt)
                        <p class="mb-0">
                            <span class="spacing">
                                @if($lang == 'ar-SA')
                                    <span>{{ trans($textDueAt) }} <br> <sup> {{ trans($textDueAt, [], 'en-GB') }} </sup></span>
                                @else
                                    <span>{{ trans($textDueAt) }} <br> <sup> {{ trans($textDueAt, [], 'ar-SA')  }} </sup></span>
                                @endif
                            </span>

                            <span class="mx-2 spacing">
                                @date($document->due_at)
                            </span>
                        </p>
                    @endif
                @stack('due_at_input_end')

                @foreach ($document->totals_sorted as $total)
                    @if ($total->code == 'total')
                        <p class="mb-0">
                            <span class="spacing">
                                @if($lang == 'ar-SA')
                                    <span>{{ trans($total->name) }} <br> <sup> {{ trans($total->name, [], 'en-GB') }} </sup></span>
                                @else
                                    <span>{{ trans($total->name) }} <br> <sup> {{ trans($total->name, [], 'ar-SA')  }} </sup></span>
                                @endif
                            </span>

                            <span class="mx-2 spacing">
                                {{-- @money($total->amount - $document->paid, $document->currency_code, true) --}}
                                {{-- {{ number_format($total->amount, $document->currency->precision) . $document->currency->symbol}} --}}
                                @if(app()->getLocale()=='ar-SA' && $document->currency_code=='SAR')
                                {{ number_format($total->amount, $document->currency->precision) . $document->currency->symbol}}
                                @else
                                    @money($total->amount, $document->currency_code, true)
                                @endif
                            </span>
                        </p>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    @if (! $hideItems)
        <div class="row">
            <div class="col-100">
                <div class="text">
                    <table class="c-lines invoiceTable">
                        <thead>
                            <tr>
                                @stack('id_th_start')
                                    <th class=" text text-white text-alignment-left {{app()->getLocale()=='ar-SA'?' text-left':' text-right '}}">
                                        #
                                    </th>
                                @stack('id_th_end')

                                @stack('name_th_start')
                                    @if (! $hideItems || (! $hideName && ! $hideDescription))
                                        <th class="item text text-alignment-left {{app()->getLocale()=='ar-SA'?' text-left ':' text-right '}}">
                                            @if($lang == 'ar-SA')
                                                <span>{{ (trans_choice($textItems, 2) != $textItems) ? trans_choice($textItems, 2) : trans($textItems) }} <br> <sup> {{ (trans_choice($textItems, 2) != $textItems) ? trans_choice($textItems, 2, [], 'en-GB') : trans($textItems, [], 'en-GB') }} </sup></span>
                                            @else
                                                <span>{{ (trans_choice($textItems, 2) != $textItems) ? trans_choice($textItems, 2) : trans($textItems) }} <br> <sup> {{ (trans_choice($textItems, 2) != $textItems) ? trans_choice($textItems, 2, [], 'ar-SA') : trans($textItems, [], 'ar-SA') }} </sup></span>
                                            @endif
                                        </th>
                                    @endif
                                @stack('name_th_end')

                                @stack('batch_number_th_start')
                                @if (!$hideBatchNumber)
                                    <th
                                        class="batch_number text text-white text-alignment-left {{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }}">
                                        @if ($lang == 'ar-SA')
                                            <span>{{ trans($textBatchNumber) }} <br> <sup>
                                                    {{ trans($textBatchNumber, [], 'en-GB') }} </sup></span>
                                        @else
                                            <span>{{ trans($textBatchNumber) }} <br> <sup>
                                                    {{ trans($textBatchNumber, [], 'ar-SA') }} </sup></span>
                                        @endif
                                    </th>
                                @endif
                                @stack('batch_number_th_end')

                                @stack('expire_date_th_start')
                                @if (!$hideExpireDate)
                                    <th
                                        class="batch_number text text-white text-alignment-left {{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }}">
                                        @if ($lang == 'ar-SA')
                                            <span>{{ trans($textExpireDate) }} <br> <sup>
                                                    {{ trans($textExpireDate, [], 'en-GB') }} </sup></span>
                                        @else
                                            <span>{{ trans($textExpireDate) }} <br> <sup>
                                                    {{ trans($textExpireDate, [], 'ar-SA') }} </sup></span>
                                        @endif
                                    </th>
                                @endif
                                @stack('expire_date_th_end')

                                @stack('production_date_th_start')
                                @if (!$hideProductionDate)
                                    <th
                                        class="batch_number text text-white text-alignment-left {{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }}">
                                        @if ($lang == 'ar-SA')
                                            <span>{{ trans($textProductionDate) }} <br> <sup>
                                                    {{ trans($textProductionDate, [], 'en-GB') }} </sup></span>
                                        @else
                                            <span>{{ trans($textProductionDate) }} <br> <sup>
                                                    {{ trans($textProductionDate, [], 'ar-SA') }} </sup></span>
                                        @endif
                                    </th>
                                @endif
                                @stack('production_date_th_end')

                                @stack('quantity_th_start')
                                    @if (! $hideQuantity)
                                        <th class="quantity text text-alignment-left {{app()->getLocale()=='ar-SA'?' text-left ':' text-right '}}">
                                            @if($lang == 'ar-SA')
                                                <span>{{ trans($textQuantity) }} <br> <sup> {{ trans($textQuantity, [], 'en-GB') }} </sup></span>
                                            @else
                                                <span>{{ trans($textQuantity) }} <br> <sup> {{ trans($textQuantity, [], 'ar-SA')  }} </sup></span>
                                            @endif
                                        </th>
                                    @endif
                                @stack('quantity_th_end')

                                @stack('price_th_start')
                                    @if (! $hidePrice)
                                        <th class="price text text-alignment-left {{app()->getLocale()=='ar-SA'?' text-left ':' text-right '}}">
                                            @if($lang == 'ar-SA')
                                                <span>{{ trans($textPrice) }} <br> <sup> {{ trans($textPrice, [], 'en-GB') }} </sup></span>
                                            @else
                                                <span>{{ trans($textPrice) }} <br> <sup> {{ trans($textPrice, [], 'ar-SA')  }} </sup></span>
                                            @endif
                                        </th>
                                    @endif
                                @stack('price_th_end')

                                @stack('subtotal_th_start')
                                    @if (! $hidePrice)
                                        <th class="price text text-alignment-left {{app()->getLocale()=='ar-SA'?' text-left':' text-right '}}">
                                            @if($lang == 'ar-SA')
                                                <span>{{ trans("invoices.sub_total") }} <br> <sup> {{ trans("invoices.sub_total", [], 'en-GB') }} </sup></span>
                                            @else
                                                <span>{{ trans("invoices.sub_total") }} <br> <sup> {{ trans("invoices.sub_total", [], 'ar-SA')  }} </sup></span>
                                            @endif
                                        </th>
                                    @endif
                                @stack('subtotal_th_end')

                                @if (! $hideDiscount)
                                    @if (in_array(setting('localisation.discount_location', 'total'), ['item', 'both']))
                                        @stack('discount_td_start')
                                        <th class="discount text text-alignment-left {{app()->getLocale()=='ar-SA'?' text-left ':' text-right '}}">
                                            @if($lang == 'ar-SA')
                                                <span>{{ trans('invoices.discount') }} <br> <sup> {{ trans('invoices.discount', [], 'en-GB') }} </sup></span>
                                            @else
                                                <span>{{ trans('invoices.discount') }} <br> <sup> {{ trans('invoices.discount', [], 'ar-SA')  }} </sup></span>
                                            @endif
                                        </th>
                                        @stack('discount_td_end')
                                    @endif
                                @endif

                                @stack('tax_rate_th_start')
                                    @if (! $hidePrice)
                                        <th class="price text text-alignment-left {{app()->getLocale()=='ar-SA'?' text-left':' text-right '}}">
                                            @if($lang == 'ar-SA')
                                                <span>{{ trans("general.tax_rate") }} <br> <sup> {{ trans("general.tax_rate", [], 'en-GB') }} </span>
                                            @else
                                                <span>{{ trans("general.tax_rate") }} <br> <sup> {{ trans("general.tax_rate", [], 'ar-SA') }} </span>
                                            @endif
                                        </th>
                                    @endif
                                @stack('tax_rate_th_end')

{{--                                @stack('tax_amount_th_start')--}}
{{--                                    @if (! $hidePrice)--}}
{{--                                        <th class="price text text-alignment-left {{app()->getLocale()=='ar-SA'?' text-left':' text-right '}}">--}}
{{--                                            @if($lang == 'ar-SA')--}}
{{--                                                <span>{{ trans("general.tax_amount") }} <br> <sup> {{ trans("general.tax_amount", [], 'en-GB') }} </span>--}}
{{--                                            @else--}}
{{--                                                <span>{{ trans("general.tax_amount") }} <br> <sup> {{ trans("general.tax_amount", [], 'ar-SA') }} </span>--}}
{{--                                            @endif--}}
{{--                                        </th>--}}
{{--                                    @endif--}}
{{--                                @stack('tax_amount_th_end')--}}



                                @if (! $hideTax)
                                    @stack('tax_td_start')
                                        <th class="tax text text-white text-alignment-left {{app()->getLocale()=='ar-SA'?' text-left':' text-right '}}">
                                            @if($lang == 'ar-SA')
                                                <span>{{ trans('invoices.tax') }} <br> <sup> {{ trans('invoices.tax', [], 'en-GB') }} </sup></span>
                                            @else
                                                <span>{{ trans('invoices.tax') }} <br> <sup> {{ trans('invoices.tax', [], 'ar-SA')  }} </sup></span>
                                            @endif
                                        </th>
                                    @stack('tax_td_end')
                                @endif

                                @stack('total_th_start')
                                    @if (! $hideAmount)
                                        <th class="total text text-alignment-left {{app()->getLocale()=='ar-SA'?' text-left ':' text-right '}}">
                                            @if($lang == 'ar-SA')
                                                <span>{{ trans($textAmount) }} <br> <sup> {{ trans($textAmount, [], 'en-GB') }} </sup></span>
                                            @else
                                                <span>{{ trans($textAmount) }} <br> <sup> {{ trans($textAmount, [], 'ar-SA')  }} </sup></span>
                                            @endif
                                        </th>
                                    @endif
                                @stack('total_th_end')
                            </tr>
                        </thead>

                        <tbody>
                            @if ($document->items->count())
                                @foreach($document->items as $item)
                                    <x-documents.template.line-item
                                        type="{{ $type }}"
                                        :item="$item"
                                        :document="$document"
                                        hide-items="{{ $hideItems }}"
                                        hide-name="{{ $hideName }}"
                                        hide-description="{{ $hideDescription }}"
                                        hide-quantity="{{ $hideQuantity }}"
                                        hide-price="{{ $hidePrice }}"
                                        hide-discount="{{ $hideDiscount }}"
                                        hide-amount="{{ $hideAmount }}"
                                    />
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="5" class="text-center text empty-items">
                                        {{ trans('documents.empty_items') }}
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <div class="row mt-4 clearfix">
        <div class="col-60">
            <div class="text p-index-left">
                @stack('notes_input_start')
                @if ($document->notes)
                    <p class="">
                        @if($lang == 'ar-SA')
                            <span>{{ trans_choice('general.notes', 2) }} <br> <sup> {{ trans_choice('general.notes', 2, [], 'en-GB') }} </sup></span>
                        @else
                            <span>{{ trans_choice('general.notes', 2) }} <br> <sup> {{ trans_choice('general.notes', 2, [], 'ar-SA') }} </sup></span>
                        @endif
                    </p>

                    {!! nl2br($document->notes) !!}
                @endif
            @stack('notes_input_end')
            </div>
        </div>

        <div class="col-40 float-right text-right">
            @foreach ($document->totals_sorted as $total)
                @if ($total->code != 'total')
                    @stack($total->code . '_total_tr_start')
                    <div class="text border-bottom-dashed py-1 flex justify-between" >
                        <strong class="">
                            @if($lang == 'ar-SA')
                                <span>{{ trans($total->title) }} <br> <sup> {{ trans($total->title, [], 'en-GB') }} </sup></span>
                            @else
                                <span>{{ trans($total->title) }} <br> <sup> {{ trans($total->title, [], 'ar-SA') }} </sup></span>
                            @endif
                        </strong>

                        <span>
                            @if(app()->getLocale()=='ar-SA' && $document->currency_code=='SAR')
                            {{ number_format($total->amount, $document->currency->precision) . $document->currency->symbol}}
                            @else
                                @money($total->amount, $document->currency_code, true)
                            @endif
                        </span>
                    </div>
                    @stack($total->code . '_total_tr_end')
                @else
                    @if ($document->paid)
                        @stack('paid_total_tr_start')
                        <div class="text border-bottom-dashed py-1 flex justify-between">
                            <strong class="">
                                @if($lang == 'ar-SA')
                                    <span>{{ trans('invoices.paid') }} <br> <sup> {{ trans('invoices.paid', [], 'en-GB') }} </sup></span>
                                @else
                                    <span>{{ trans('invoices.paid') }} <br> <sup> {{ trans('invoices.paid', [], 'ar-SA')  }} </sup></span>
                                @endif
                            </strong>

                            <span>
                                @if(app()->getLocale()=='ar-SA' && $document->currency_code=='SAR')
                                    - {{ number_format($document->paid, $document->currency->precision) . $document->currency->symbol}}
                                @else
                                    - @money($document->paid, $document->currency_code, true)
                                @endif
                            </span>
                        </div>
                        @stack('paid_total_tr_end')
                    @endif

                    @stack('grand_total_tr_start')
                    <div class="text border-bottom-dashed py-1 flex justify-between">
                        <strong class="">
                            @if($lang == 'ar-SA')
                                <span>{{ trans($total->name) }} <br> <sup> {{ trans($total->name, [], 'en-GB') }} </sup></span>
                            @else
                                <span>{{ trans($total->name) }} <br> <sup> {{ trans($total->name, [], 'ar-SA')  }} </sup></span>
                            @endif
                        </strong>

                        <span>
                            @if(app()->getLocale()=='ar-SA' && $document->currency_code=='SAR')
                                {{ number_format($document->amount_due, $document->currency->precision) . $document->currency->symbol}}
                            @else
                                @money($document->amount_due, $document->currency_code, true)
                            @endif
                        </span>
                    </div>
                    @stack('grand_total_tr_end')
                @endif
            @endforeach
        </div>
    </div>

    @if (! $hideFooter)
        @if ($document->footer)
            <div class="row mt-1">
                <div class="col-100">
                    <div class="text company">
                        <strong>
                            {!! nl2br($document->footer) !!}
                        </strong>
                    </div>
                </div>
            </div>
        @endif
    @endif
</div>
