<div class="print-template">
    <div class="row">
        <div class="col-100">
            <div class="text text-dark text-center my-2">
                <h3>
                    @if ($document->type == 'invoice')
                        @if ($lang == 'ar-SA')
                            <span>{{ trans('invoices.title') }} <br> <sup> {{ trans('invoices.title', [], 'en-GB') }}
                                </sup></span>
                        @else
                            <span>{{ trans('invoices.title') }} <br> <sup> {{ trans('invoices.title', [], 'ar-SA') }}
                                </sup></span>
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
            <div class="text right-column px-4 mb-2 {{ app()->getLocale() == 'ar-SA' ? 'text-right' : 'text-left' }}">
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

                    @if (!$hideCompanyPhone)
                        @if (setting('company.phone'))
                            <p>
                                {{ setting('company.phone') }}
                            </p>
                        @endif
                    @endif

                    @if (!$hideCompanyEmail)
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
                @if (
                    $document->type == 'invoice' ||
                        $document->type == 'bill' ||
                        $document->type == 'credit-note' ||
                        $document->type == 'pos-order' ||
                        $document->type == 'debit-note')
                    @if ($document->type != 'sales-order' || $document->type != 'purchase-order' || $document->type != 'estimate')
                        <div class="my-auto ">
                            <div class="mt-1">
                                <img src="data:image/svg+xml;base64,{!! base64_encode(QrCode::size(150)->generate($document->ZATCAQrCodeString)) !!}" width="150"
                                    height="150" />'
                            </div>
                        </div>
                    @endif
                @endif
            </div>
        </div>

        <div class="col-33">
            <div class="text {{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }}">
                @stack('company_logo_start')
                @if (!$hideCompanyLogo)
                    @if (!empty($document->contact->logo) && !empty($document->contact->logo->id))
                        <img class="" style="width:105px" src="{{ $logo }}"
                            alt="{{ $document->contact_name }}" />
                    @elseif(setting('company.logo'))
                        <img class="" style="width:155px" src="{{ $document->company->image_url }}"
                            alt="{{ setting('company.name') }}" />
                    @else
                        <img class="" style="width:105px" src="{{ $document->company->image_url }}"
                            alt="{{ setting('company.name') }}" />
                    @endif
                @endif
                @stack('company_logo_end')
            </div>
        </div>

    </div>

    <div class="row mt-2">
        <div class="col-60">
            <div class="text p-index-left">
                @if (!$hideContactInfo)
                    <p class=" mb-0">
                        @if ($lang == 'ar-SA')
                            <span>{{ trans('general.' . strtolower(str_replace(' ', '_', $textDocumentTitle)) . '_to') }}
                                <br> <sup>
                                    {{ trans('general.' . strtolower(str_replace(' ', '_', $textDocumentTitle)) . '_to', [], 'en-GB') }}
                                </sup></span>
                        @else
                            <span>{{ trans('general.' . strtolower(str_replace(' ', '_', $textDocumentTitle)) . '_to') }}
                                <br> <sup>
                                    {{ trans('general.' . strtolower(str_replace(' ', '_', $textDocumentTitle)) . '_to', [], 'ar-SA') }}
                                </sup></span>
                        @endif
                    </p>
                @endif

                @stack('name_input_start')
                @if (!$hideContactName)
                    <p>{{ $document->contact_name }}</p>
                @endif
                @stack('name_input_end')

                @stack('address_input_start')
                @if (!$hideContactAddress)
                    <p>
                        {!! nl2br($document->contact_address) !!}
                        <br>
                        {!! $document->contact_location !!}
                    </p>
                @endif
                @stack('address_input_end')

                @stack('tax_number_input_start')
                @if (!$hideContactTaxNumber)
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
                @if (!$hideContactPhone)
                    @if ($document->contact_phone)
                        <p>
                            {{ $document->contact_phone }}
                        </p>
                    @endif
                @endif
                @stack('phone_input_end')

                @stack('email_start')
                @if (!$hideContactEmail)
                    <p class="small-text">
                        {{ $document->contact_email }}
                    </p>
                @endif
                @stack('email_input_end')
            </div>
        </div>

        <div class="col-40">
            <div class="text p-index-right">
                @stack('document_number_input_start')
                @if (!$hideDocumentNumber)
                    <p class="mb-0">
                        <span class="font-semibold spacing w-numbers">
                            @if ($lang == 'ar-SA')
                                <span>{{ trans($textDocumentNumber) }} <br> <sup>
                                        {{ trans($textDocumentNumber, [], 'en-GB') }} </sup></span>
                            @else
                                <span>{{ trans($textDocumentNumber) }} <br> <sup>
                                        {{ trans($textDocumentNumber, [], 'ar-SA') }} </sup></span>
                            @endif
                        </span>

                        <span class="spacing {{ app()->getLocale() == 'ar-SA' ? ' float-left' : ' float-right ' }}">
                            {{ $document->document_number }}
                        </span>
                    </p>
                @endif
                @stack('document_number_input_end')

                @stack('order_number_input_start')
                @if (!$hideOrderNumber)
                    @if ($document->order_number)
                        <p class="mb-0">
                            <span class="font-semibold spacing w-numbers">
                                @if ($lang == 'ar-SA')
                                    <span>{{ trans($textOrderNumber) }} <br> <sup>
                                            {{ trans($textOrderNumber, [], 'en-GB') }} </sup></span>
                                @else
                                    <span>{{ trans($textOrderNumber) }} <br> <sup>
                                            {{ trans($textOrderNumber, [], 'ar-SA') }} </sup></span>
                                @endif
                            </span>

                            <span class="spacing {{ app()->getLocale() == 'ar-SA' ? ' float-left' : ' float-right ' }}">
                                @if(isset($document->quotation_id) && $document->quotation_id)
                                    <a href="{{ route('estimates.estimates.show', $document->quotation_id) }}"
                                       class="text-blue-600 font-bold underline"
                                       style="color: #1d4ed8; text-decoration: underline;">
                                        {{ $document->order_number }}
                                    </a>
                                @else
                                    {{ $document->order_number }}
                                @endif
                            </span>
                        </p>
                    @endif
                @endif
                @stack('order_number_input_end')

                @stack('issued_at_input_start')
                @if (!$hideIssuedAt)
                    <p class="mb-0">
                        <span class="font-semibold spacing w-numbers">
                            @if ($lang == 'ar-SA')
                                <span>{{ trans($textIssuedAt) }} <br> <sup> {{ trans($textIssuedAt, [], 'en-GB') }}
                                    </sup></span>
                            @else
                                <span>{{ trans($textIssuedAt) }} <br> <sup> {{ trans($textIssuedAt, [], 'ar-SA') }}
                                    </sup></span>
                            @endif
                        </span>

                        <span class="spacing {{ app()->getLocale() == 'ar-SA' ? ' float-left' : ' float-right ' }}">
                            @date($document->issued_at)
                        </span>
                    </p>
                @endif
                @stack('issued_at_input_end')


                @stack('order_number_input_start')
                @php
                    $creditNoteDocuments = $document->creditNoteDocuments;
                    if (isset($creditNoteDocuments) && $creditNoteDocuments->isEmpty()) {
                        $enableExhibitionDispatch = false;
                    }

                    //get documnet_number of creditNoteDocuments and push it to $credit_note_number collect pluck
                    $credit_note_number = collect($document->creditNoteDocuments)->pluck('document_number')->toArray();

                    $credit_note_items = collect($document->creditNoteDocuments)
                        ->flatMap(function ($creditNoteDocument) {
                            return $creditNoteDocument->items;
                        })
                        ->map(function ($item) {
                            return [
                                'quantity' => $item->quantity,
                                'sub_total' => $item->price * $item->quantity,
                                'discount' => $item->discount_rate,
                                'tax' => $item->tax,
                                'total' => $item->total + $item->tax,
                            ];
                        })
                        ->toArray();

                    $cr_totals_sorted = collect($document->creditNoteDocuments)
                        ->flatMap(function ($creditNoteDocument) {
                            return $creditNoteDocument->totals_sorted;
                        })
                        ->map(function ($total) {
                            return [
                                'code' => $total->code,
                                'amount' => $total->amount,
                            ];
                        })
                        ->groupBy('code')
                        ->map(function ($item) {
                            return $item->sum('amount');
                        })
                        ->toArray();

                    //get credit note paid sum from creditNoteDocuments
                    $credit_note_paid = collect($document->creditNoteDocuments)
                        ->map(function ($creditNoteDocument) {
                            return $creditNoteDocument->paid;
                        })
                        ->sum();

                @endphp
                @if ($enableExhibitionDispatch && !$hideOrderNumber)
                    @foreach ($credit_note_number as $order_number)
                        <p class="mb-0">
                            <span class="font-semibold spacing w-numbers">
                                @if ($lang == 'ar-SA')
                                    <span>{{ trans('pos::sellreturn.credit_note_number') }} <br> <sup>
                                            {{ trans('pos::sellreturn.credit_note_number', [], 'en-GB') }}
                                        </sup></span>
                                @else
                                    <span>{{ trans('pos::sellreturn.credit_note_number') }} <br> <sup>
                                            {{ trans('pos::sellreturn.credit_note_number', [], 'ar-SA') }}
                                        </sup></span>
                                @endif
                            </span>

                            <span
                                class="spacing {{ app()->getLocale() == 'ar-SA' ? ' float-left' : ' float-right ' }}">
                                {{ $order_number }}
                            </span>
                        </p>
                    @endforeach
                @endif
                @stack('order_number_input_end')

                @stack('due_at_input_start')
                @if (!$hideDueAt)
                    <p class="mb-0">
                        <span class="font-semibold spacing w-numbers">
                            @if ($lang == 'ar-SA')
                                <span>{{ trans($textDueAt) }} <br> <sup> {{ trans($textDueAt, [], 'en-GB') }}
                                    </sup></span>
                            @else
                                <span>{{ trans($textDueAt) }} <br> <sup> {{ trans($textDueAt, [], 'ar-SA') }}
                                    </sup></span>
                            @endif
                        </span>

                        <span class="spacing {{ app()->getLocale() == 'ar-SA' ? ' float-left' : ' float-right ' }}">
                            @date($document->due_at)
                        </span>
                    </p>
                @endif
                @stack('due_at_input_end')

                @stack('delivery_address_input_start')
                @if (isset($document->key_value_options) && isset($document->key_value_options['delivery_address']))
                    <p class="mb-0">
                        <span class="font-semibold spacing w-numbers">
                            @if ($lang == 'ar-SA')
                                <span>{{ trans('general.delivery_address') }} <br> <sup>
                                        {{ trans('general.delivery_address', [], 'en-GB') }} </sup></span>
                            @else
                                <span>{{ trans('general.delivery_address') }} <br> <sup>
                                        {{ trans('general.delivery_address', [], 'ar-SA') }} </sup></span>
                            @endif
                        </span>

                        <span class="spacing {{ app()->getLocale() == 'ar-SA' ? ' float-left' : ' float-right ' }}">
                            {{ $document->key_value_options['delivery_address'] }}
                        </span>
                    </p>
                @endif
                @stack('delivery_address_input_end')
            </div>
        </div>
    </div>

    @if (!$hideItems)
        <div class="row">
            <div class="col-100">
                <div class="text">
                    <table class="lines invoiceTable">
                        <thead
                            style="background-color:{{ $backgroundColor }} !important; -webkit-print-color-adjust: exact;">
                            <tr>
                                @stack('id_th_start')
                                <th
                                    class=" text border-radius-first text-white text-alignment-left {{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }}">
                                    #
                                </th>
                                @stack('id_th_end')

                                @stack('name_th_start')
                                @if (!$hideItems || (!$hideName && !$hideDescription))
                                    <th
                                        class="item text text-white text-alignment-left {{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }}">
                                        @if ($lang == 'ar-SA')
                                            <span>{{ trans_choice($textItems, 2) != $textItems ? trans_choice($textItems, 2) : trans($textItems) }}
                                                <br> <sup>
                                                    {{ trans_choice($textItems, 2) != $textItems ? trans_choice($textItems, 2, [], 'en-GB') : trans($textItems, [], 'en-GB') }}
                                                </sup></span>
                                        @else
                                            <span>{{ trans_choice($textItems, 2) != $textItems ? trans_choice($textItems, 2) : trans($textItems) }}
                                                <br> <sup>
                                                    {{ trans_choice($textItems, 2) != $textItems ? trans_choice($textItems, 2, [], 'ar-SA') : trans($textItems, [], 'ar-SA') }}
                                                </sup></span>
                                        @endif
                                    </th>
                                @endif
                                @stack('name_th_end')

                                @stack('batch_number_th_start')
                                @php
                                    $hasBatchNumbers = false;
                                    foreach ($document->items as $item) {
                                        if (method_exists($item->item, 'inventory')) {
                                            $batchNumber = $item->item->inventory()->first()?->batch?->number ?? 'N/A';
                                            if (!empty($batchNumber) && $batchNumber != 'N/A') {
                                                $hasBatchNumbers = true;
                                                break;
                                            }
                                        }
                                    }
                                @endphp

                                @if (!$hideBatchNumber && $hasBatchNumbers)
                                    <th
                                        class="batch_number text text-white text-alignment-left {{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }}">
                                        @if ($lang == 'ar-SA')
                                            <span>{{ trans($textBatchNumber) }} <br>
                                                <sup>{{ trans($textBatchNumber, [], 'en-GB') }}</sup></span>
                                        @else
                                            <span>{{ trans($textBatchNumber) }} <br>
                                                <sup>{{ trans($textBatchNumber, [], 'ar-SA') }}</sup></span>
                                        @endif
                                    </th>
                                @endif
                                @stack('batch_number_th_end')

                                @stack('expire_date_th_start')

                                @php
                                    $hasProductionDates = false;
                                    $hasExpireDates = false;
                                    foreach ($document->items as $item) {
                                        if (method_exists($item->item, 'inventory')) {
                                            $productionDate = $item->item
                                                ->inventory()
                                                ->where(function ($q) {
                                                    $q->whereNotNull('production_date')->orWhereNotNull('expire_date');
                                                })
                                                ->exists();
                                            if ($productionDate) {
                                                $hasProductionDates = true;
                                                $hasExpireDates = true;
                                                break;
                                            }
                                        }
                                    }
                                @endphp


                                @if (!$hideExpireDate && $hasExpireDates)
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
                                @if (!$hideProductionDate && $hasProductionDates)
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
                                @if (!$hideQuantity)
                                    <th
                                        class="quantity text text-white text-alignment-left {{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }}">
                                        @if ($lang == 'ar-SA')
                                            <span>{{ trans($textQuantity) }} <br> <sup>
                                                    {{ trans($textQuantity, [], 'en-GB') }} </sup></span>
                                        @else
                                            <span>{{ trans($textQuantity) }} <br> <sup>
                                                    {{ trans($textQuantity, [], 'ar-SA') }} </sup></span>
                                        @endif
                                    </th>
                                @endif
                                @stack('quantity_th_end')

                                @stack('return_quantity_th_start')
                                @if ($enableExhibitionDispatch)
                                    <th
                                        class="quantity text text-white text-alignment-left {{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }}">
                                        @if ($lang == 'ar-SA')
                                            <span>{{ trans('pos::sellreturn.return_qty') }} <br> <sup>
                                                    {{ trans('pos::sellreturn.return_qty', [], 'en-GB') }}
                                                </sup></span>
                                        @else
                                            <span>{{ trans('pos::sellreturn.return_qty') }} <br> <sup>
                                                    {{ trans('pos::sellreturn.return_qty', [], 'ar-SA') }}
                                                </sup></span>
                                        @endif
                                    </th>
                                @endif
                                @stack('return_quantity_th_end')

                                @stack('price_th_start')
                                @if (!$hidePrice)
                                    <th
                                        class="price text text-white text-alignment-left {{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }}">
                                        @if ($lang == 'ar-SA')
                                            <span>{{ trans($textPrice) }} <br> <sup>
                                                    {{ trans($textPrice, [], 'en-GB') }} </sup></span>
                                        @else
                                            <span>{{ trans($textPrice) }} <br> <sup>
                                                    {{ trans($textPrice, [], 'ar-SA') }} </sup></span>
                                        @endif
                                    </th>
                                @endif
                                @stack('price_th_end')

                                @stack('subtotal_th_start')
                                @if (!$hidePrice)
                                    <th
                                        class="price text text-white text-alignment-left {{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }}">
                                        @if ($lang == 'ar-SA')
                                            <span>{{ trans('invoices.sub_total') }} <br> <sup>
                                                    {{ trans('invoices.sub_total', [], 'en-GB') }} </sup></span>
                                        @else
                                            <span>{{ trans('invoices.sub_total') }} <br> <sup>
                                                    {{ trans('invoices.sub_total', [], 'ar-SA') }} </sup></span>
                                        @endif
                                    </th>
                                @endif
                                @stack('subtotal_th_end')

                                @stack('subtotal_th_start')
                                @if ($enableExhibitionDispatch)
                                    <th
                                        class="price text text-white text-alignment-left {{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }}">
                                        @if ($lang == 'ar-SA')
                                            <span>{{ trans('pos::sellreturn.return_subtotal') }} <br> <sup>
                                                    {{ trans('pos::sellreturn.return_subtotal', [], 'en-GB') }}
                                                </sup></span>
                                        @else
                                            <span>{{ trans('pos::sellreturn.return_subtotal') }} <br> <sup>
                                                    {{ trans('pos::sellreturn.return_subtotal', [], 'ar-SA') }}
                                                </sup></span>
                                        @endif
                                    </th>
                                @endif
                                @stack('subtotal_th_end')

                                @if (!$hideDiscount)
                                    @if (in_array(setting('localisation.discount_location', 'total'), ['item', 'both']))
                                        @stack('discount_td_start')
                                        <th
                                            class="discount text text-white text-alignment-left {{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }}">
                                            @if ($lang == 'ar-SA')
                                                <span>{{ trans('invoices.discount') }} <br> <sup>
                                                        {{ trans('invoices.discount', [], 'en-GB') }} </sup></span>
                                            @else
                                                <span>{{ trans('invoices.discount') }} <br> <sup>
                                                        {{ trans('invoices.discount', [], 'ar-SA') }} </sup></span>
                                            @endif
                                        </th>
                                        @stack('discount_td_end')
                                    @endif
                                @endif


                                @stack('tax_rate_th_start')
                                @if (!$hidePrice)
                                    <th
                                        class="price text text-white text-alignment-left {{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }}">
                                        @if ($lang == 'ar-SA')
                                            <span>{{ trans('general.tax_rate') }} <br> <sup>
                                                    {{ trans('general.tax_rate', [], 'en-GB') }} </span>
                                        @else
                                            <span>{{ trans('general.tax_rate') }} <br> <sup>
                                                    {{ trans('general.tax_rate', [], 'ar-SA') }} </span>
                                        @endif
                                    </th>
                                @endif
                                @stack('tax_rate_th_end')

                                {{--                                @stack('tax_amount_th_start') --}}
                                {{--                                    @if (!$hidePrice) --}}
                                {{--                                        <th class="price text text-white text-alignment-left {{app()->getLocale()=='ar-SA'?' text-left':' text-right '}}"> --}}
                                {{--                                            @if ($lang == 'ar-SA') --}}
                                {{--                                                <span>{{ trans("general.tax_amount") }} <br> <sup> {{ trans("general.tax_amount", [], 'en-GB') }} </span> --}}
                                {{--                                            @else --}}
                                {{--                                                <span>{{ trans("general.tax_amount") }} <br> <sup> {{ trans("general.tax_amount", [], 'ar-SA') }} </span> --}}
                                {{--                                            @endif --}}
                                {{--                                        </th> --}}
                                {{--                                    @endif --}}
                                {{--                                @stack('tax_amount_th_end') --}}


                                @if (!$hideTax)
                                    @stack('tax_td_start')
                                    <th
                                        class="tax text text-white text-alignment-left {{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }}">
                                        @if ($lang == 'ar-SA')
                                            <span>{{ trans('invoices.tax') }} <br> <sup>
                                                    {{ trans('invoices.tax', [], 'en-GB') }} </sup></span>
                                        @else
                                            <span>{{ trans('invoices.tax') }} <br> <sup>
                                                    {{ trans('invoices.tax', [], 'ar-SA') }} </sup></span>
                                        @endif
                                    </th>
                                    @stack('tax_td_end')
                                @endif

                                @if ($enableExhibitionDispatch)
                                    @stack('return_tax_td_start')
                                    <th
                                        class="tax text text-white text-alignment-left {{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }}">
                                        @if ($lang == 'ar-SA')
                                            <span>{{ trans('pos::sellreturn.return_tax') }} <br> <sup>
                                                    {{ trans('pos::sellreturn.return_tax', [], 'en-GB') }}
                                                </sup></span>
                                        @else
                                            <span>{{ trans('pos::sellreturn.return_tax') }} <br> <sup>
                                                    {{ trans('pos::sellreturn.return_tax', [], 'ar-SA') }}
                                                </sup></span>
                                        @endif
                                    </th>
                                    @stack('return_tax_td_end')
                                @endif

                                @stack('total_th_start')
                                @if (!$hideAmount)
                                    <th
                                        class="total text text-alignment-left text-white {{ app()->getLocale() == 'ar-SA' ? ' text-left' : ' text-right ' }} ">
                                        @if ($lang == 'ar-SA')
                                            <span>{{ trans($textAmount) }} <br> <sup>
                                                    {{ trans($textAmount, [], 'en-GB') }} </sup></span>
                                        @else
                                            <span>{{ trans($textAmount) }} <br> <sup>
                                                    {{ trans($textAmount, [], 'ar-SA') }} </sup></span>
                                        @endif
                                    </th>
                                @endif
                                @stack('total_th_end')

                                @if ($enableExhibitionDispatch)
                                    <th class="total text text-white text-alignment-left border-radius-last text-left ">
                                        @if ($lang == 'ar-SA')
                                            <span>{{ trans('pos::sellreturn.return_total') }} <br> <sup>
                                                    {{ trans('pos::sellreturn.return_total', [], 'en-GB') }}
                                                </sup></span>
                                        @else
                                            <span>{{ trans('pos::sellreturn.return_total') }} <br> <sup>
                                                    {{ trans('pos::sellreturn.return_total', [], 'ar-SA') }}
                                                </sup></span>
                                        @endif
                                    </th>
                                @endif
                                @stack('total_th_end')

                            </tr>
                        </thead>

                        <tbody>
                            @if ($document->items->count())
                                @php $item_row = 1; @endphp
                                @foreach ($document->items as $item)
                                    <x-documents.template.line-item type="{{ $type }}" :item="$item"
                                        :document="$document" hide-items="{{ $hideItems }}"
                                        hide-name="{{ $hideName }}" hide-description="{{ $hideDescription }}"
                                        hide-quantity="{{ $hideQuantity }}" hide-price="{{ $hidePrice }}"
                                        hide-discount="{{ $hideDiscount }}"
                                        hide-batch-number="{{ $hideBatchNumber }}" hide-tax="{{ $hideTax }}"
                                        hide-amount="{{ $hideAmount }}" item-row-index="{{ $item_row }}"
                                        :enable-exhibition-dispatch="$enableExhibitionDispatch" :return-items="$credit_note_items" :has-batch-numbers="$hasBatchNumbers" />
                                    @php
                                        $item_row++;
                                    @endphp
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="5" class="text text-center empty-items">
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
                        @if ($lang == 'ar-SA')
                            <span>{{ trans_choice('general.notes', 2) }} <br> <sup>
                                    {{ trans_choice('general.notes', 2, [], 'en-GB') }} </sup></span>
                        @else
                            <span>{{ trans_choice('general.notes', 2) }} <br> <sup>
                                    {{ trans_choice('general.notes', 2, [], 'ar-SA') }} </sup></span>
                        @endif
                    </p>

                    {!! nl2br($document->notes) !!}
                @endif
                @stack('notes_input_end')
            </div>
        </div>

        <div class="col-40 float-right text-right">

            @php
                $requiredTotals = ['sub_total', 'discount', 'tax'];
                $allTotals = collect();

                foreach ($requiredTotals as $code) {
                    $existing = $document->totals_sorted->where('code', $code)->first();
                    if ($existing) {
                        $allTotals->push($existing);
                                    } else {
                        $title = '';
                        if ($code == 'discount') {
                            $title = 'invoices.discount';
                        } elseif ($code == 'tax') {
                            $title = 'general.vat';
                        } elseif ($code == 'sub_total') {
                            $title = 'invoices.sub_total';
                        }

                        $allTotals->push(
                            (object) [
                                'code' => $code,
                                'title' => $title, // FIX: Use proper translation key
                                'amount' => 0,
                            ],
                        );
                    }
                }

            $allTotals->push($document->totals_sorted->where('code', 'total')->first());
                        @endphp

            @foreach ($allTotals as $total)
                @if ($total->code != 'total')
                    @stack($total->code . '_total_tr_start')
                    <div class="text border-bottom-1 py-1 flex justify-between">
                        <span class=" ">
                            @if ($lang == 'ar-SA')
                                @if (str_contains($total->title, 'VAT') || $total->code == 'tax')
                                    <span>{{ trans('general.vat') }}
                                        @if ($document->item_taxes->first()->tax->rate ?? false)
                                            ({{ $document->item_taxes->first()->tax->rate }}%)
                                        @else
                                            (0%)
                                        @endif
                                        <br> <sup>{{ trans('general.vat', [], 'en-GB') }}
                                            @if ($document->item_taxes->first()->tax->rate ?? false)
                                                ({{ $document->item_taxes->first()->tax->rate }}%)
                                            @else
                                                (0%)
                                            @endif
                                        </sup>
                                    </span>
                                @elseif($total->code == 'discount')
                                    @if ($total->amount == 0)
                                        <span> {{ trans('invoices.discount') }} (0%)
                                            <br> <sup>{{ trans('invoices.discount', [], 'en-GB') }} (0%)</sup></span>
                                    @else
                                        span> {{ trans('invoices.total') }} {{ $total->title }} <br>
                                        <sup>{{ trans('invoices.discount', [], 'en-GB') }} {{ $total->title }}</sup>
                        </span>
                @endif
            @else
                <span>{{ trans($total->title) }} <br> <sup> {{ trans($total->title, [], 'en-GB') }}</sup></span>
            @endif
        @else
            @if (str_contains($total->title, 'VAT') || $total->code == 'tax')
                <span>{{ trans('general.vat') }}
                    @if ($document->item_taxes->first()->tax->rate ?? false)
                        ({{ $document->item_taxes->first()->tax->rate }}%)
                    @else
                        (0%)
                    @endif
                    <br> <sup>{{ trans('general.vat', [], 'ar-SA') }}
                        @if ($document->item_taxes->first()->tax->rate ?? false)
                            ({{ $document->item_taxes->first()->tax->rate }}%)
                        @else
                            (0%)
                        @endif
                    </sup>
                </span>
            @elseif($total->code == 'discount')
                @if ($total->amount == 0)
                    <span>  {{ trans('invoices.discount') }} (0%) <br>
                        <sup>{{ trans('invoices.discount', [], 'ar-SA') }} (0%)</sup></span>
                @else
                    <span> {{ $total->title }} <br>
                        <sup>{{ trans('invoices.discount', [], 'ar-SA') }} {{ $total->title }}</sup></span>
                @endif
            @else
                <span>{{ trans($total->title) }} <br> <sup> {{ trans($total->title, [], 'ar-SA') }}</sup></span>
            @endif
            @endif
            </span>

            <span>
                @if (app()->getLocale() == 'ar-SA' && $document->currency_code == 'SAR')
                    {{ number_format($total->amount, $document->currency->precision) . $document->currency->symbol }}
                @else
                    @money($total->amount, $document->currency_code, true)
                @endif
            </span>
        </div>
        @stack($total->code . '_total_tr_end')


        //discounts
        @if ($total->code == 'discount')
            @php
                $subtotal = $document->totals_sorted->where('code', 'sub_total')->first()->amount ?? 0;
                $discount = $document->totals_sorted->where('code', 'discount')->first()->amount ?? 0;
                $total_after_discount = $subtotal - abs($discount);
            @endphp
            <div class="text border-bottom-1 py-1 flex justify-between">
                <span class>
                    @if ($lang == 'ar-SA')
                        <span>{{ trans('invoices.total_after_discount') }} <br> <sup>
                                {{ trans('invoices.total_after_discount', [], 'en-GB') }}</sup></span>
                    @else
                        <span>{{ trans('invoices.total_after_discount') }} <br> <sup>
                                {{ trans('invoices.total_after_discount', [], 'ar-SA') }}</sup></span>
                    @endif
                </span>
                <span>
                    @if (app()->getLocale() == 'ar-SA' && $document->currency_code == 'SAR')
                        {{ number_format($total_after_discount, $document->currency->precision) . $document->currency->symbol }}
                    @else
                        @money($total_after_discount, $document->currency_code, true)
                    @endif
                </span>
            </div>
        @endif

        @if ($enableExhibitionDispatch)
            @stack($total->code . '_total_tr_start')
            <div class="text border-bottom-1 py-1 flex justify-between">
                <span class=" ">
                    @if ($lang == 'ar-SA')
                        <span>{{ trans('pos::sellreturn.return_after') . ' ' . trans($total->title) }} <br> <sup>
                                {{ trans('pos::sellreturn.return_after', [], 'en-GB') . ' ' . trans($total->title, [], 'en-GB') }}
                            </sup></span>
                    @else
                        <span>{{ trans('pos::sellreturn.return_after') . ' ' . trans($total->title) }} <br> <sup>
                                {{ trans('pos::sellreturn.return_after', [], 'en-GB') . ' ' . trans($total->title, [], 'ar-SA') }}
                            </sup></span>
                    @endif
                </span>

                <span>
                    @if (app()->getLocale() == 'ar-SA' && $document->currency_code == 'SAR')
                        {{ number_format($total->amount - collect($cr_totals_sorted)->get($total->code, 0), $document->currency->precision) . $document->currency->symbol }}
                    @else
                        @money($total->amount - collect($cr_totals_sorted)->get($total->code, 0), $document->currency_code, true)
                    @endif
                </span>
            </div>
            @stack($total->code . '_total_tr_end')
        @endif
    @else
        @stack('grand_total_tr_start')
        <div class="text border-bottom-1 py-1 flex justify-between">
            <span class=" ">
                @if ($lang == 'ar-SA')
                    <span>{{ trans('general.total_after_vat') }} <br> <sup>
                        {{ trans('general.total_after_vat', [], 'en-GB') }}
                        </sup></span>
                @else
                    <span>{{ trans('general.total_after_vat') }} <br> <sup>
                        {{ trans('general.total_after_vat', [], 'ar-SA') }}
                    </sup></span>
                @endif
            </span>

            <span>
                @if (app()->getLocale() == 'ar-SA' && $document->currency_code == 'SAR')
                    {{ number_format($document->amount, $document->currency->precision) . $document->currency->symbol }}
                @else
                    @money($document->amount, $document->currency_code, true)
                @endif
            </span>
        </div>
        @stack('grand_total_tr_end')


        // show paid even its empty

        @stack('paid_total_tr_start')
        <div class="text border-bottom-1 py-1 flex justify-between">
            <span class=" ">
                @if ($lang == 'ar-SA')
                    <span>{{ trans('invoices.paid') }} <br> <sup>
                            {{ trans('invoices.paid', [], 'en-GB') }} </sup></span>
                @else
                    <span>{{ trans('invoices.paid') }} <br> <sup>
                            {{ trans('invoices.paid', [], 'ar-SA') }} </sup></span>
                @endif
            </span>

            <span>
                @if (app()->getLocale() == 'ar-SA' && $document->currency_code == 'SAR')
                    {{ number_format($document->paid ?? 0, $document->currency->precision) . $document->currency->symbol }}
                @else
                    @money($document->paid ?? 0, $document->currency_code, true)
                @endif
            </span>
        </div>
        @stack('paid_total_tr_end')

        // due amount to show if any due
        @if ($document->amount_due > 0)
            @stack('due_amount_tr_start')
            <div class="text border-bottom-1 py-1 flex justify-between">
                <span class=" ">
                    @if ($lang == 'ar-SA')
                        <span>{{ trans('invoices.amount_due') }} <br> <sup>
                                {{ trans('invoices.amount_due', [], 'en-GB') }}</sup></span>
                    @else
                        <span>{{ trans('invoices.amount_due') }} <br> <sup>
                                {{ trans('invoices.amount_due', [], 'ar-SA') }}</sup></span>
                    @endif
                </span>
                <span>
                    @if (app()->getLocale() == 'ar-SA' && $document->currency_code == 'SAR')
                        {{ number_format($document->amount_due, $document->currency->precision) . $document->currency->symbol }}
                    @else
                        @money($document->amount_due, $document->currency_code, true)
                    @endif
                </span>
            </div>
            @stack('due_amount_tr_end')
        @endif


        @if ($document->paid && $enableExhibitionDispatch)
            @stack('paid_total_tr_start')
            <div class="text border-bottom-1 py-1 flex justify-between">
                <span class=" ">
                    @if ($lang == 'ar-SA')
                        <span>{{ trans('pos::sellreturn.return_after') . ' ' . trans('invoices.paid') }} <br> <sup>
                                {{ trans('pos::sellreturn.return_after', [], 'ar-SA') . ' ' . trans('invoices.paid', [], 'en-GB') }}
                            </sup></span>
                    @else
                        <span>{{ trans('pos::sellreturn.return_after') . ' ' . trans('invoices.paid') }} <br> <sup>
                                {{ trans('pos::sellreturn.return_after', [], 'ar-SA') . ' ' . trans('invoices.paid', [], 'ar-SA') }}
                            </sup></span>
                    @endif
                </span>

                <span>
                    @if (app()->getLocale() == 'ar-SA' && $document->currency_code == 'SAR')
                        {{ number_format($document->paid - $credit_note_paid, $document->currency->precision) . $document->currency->symbol }}
                    @else
                        @money($document->paid - $credit_note_paid, $document->currency_code, true)
                    @endif
                </span>
            </div>

            <div class="text border-bottom-1 py-1 flex justify-between">
                <span class=" ">
                    @if ($lang == 'ar-SA')
                        <span>{{ trans('pos::sellreturn.return_after_balance') }} <br> <sup>
                                {{ trans('pos::sellreturn.return_after_balance', [], 'ar-SA') }} </sup></span>
                    @else
                        <span>{{ trans('pos::sellreturn.return_after_balance') }} <br> <sup>
                                {{ trans('pos::sellreturn.return_after_balance', [], 'ar-SA') }} </sup></span>
                    @endif
                </span>

                <span>
                    @php
                        $after_return_balance = $document->paid - $credit_note_paid;
                    @endphp
                    @if (app()->getLocale() == 'ar-SA' && $document->currency_code == 'SAR')
                        {{ number_format($document->paid - $after_return_balance, $document->currency->precision) . $document->currency->symbol }}
                    @else
                        @money($document->paid - $after_return_balance, $document->currency_code, true)
                    @endif
                </span>
            </div>

            @stack('paid_total_tr_end')
        @endif

        {{-- @if ($document->paid && $enableExhibitionDispatch)
                        @stack('paid_total_tr_start')
                        <div class="text border-bottom-1 py-1 flex justify-between">
                            <span class=" ">
                                @if ($lang == 'ar-SA')
                                    <span>{{ trans('invoices.paid') }} <br> <sup>
                                            {{ trans('invoices.paid', [], 'en-GB') }} </sup></span>
                                @else
                                    <span>{{ trans('invoices.paid') }} <br> <sup>
                                            {{ trans('invoices.paid', [], 'ar-SA') }} </sup></span>
                                @endif
                            </span>

                            <span>
                                @if (app()->getLocale() == 'ar-SA' && $document->currency_code == 'SAR')

                                    {{ number_format($credit_note_paid, $document->currency->precision) . $document->currency->symbol }}
                                @else
                                     @money($credit_note_paid, $document->currency_code, true)
                                @endif
                            </span>
                        </div>
                        @stack('paid_total_tr_end')
                    @endif --}}
        @endif
        @endforeach
    </div>
</div>

@if (!$hideFooter)
    @if ($document->footer)
        <div class="row mt-4">
            <div class="col-100 text-left">
                <div class="text">
                    <strong>
                        {!! nl2br($document->footer) !!}
                    </strong>
                </div>
            </div>
        </div>
    @endif
@endif
</div>
