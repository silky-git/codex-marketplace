<tr>
    @stack('id_td_start')
    <td
        class="discount text {{ app()->getLocale() == 'ar-SA' ? ' text-alignment-left text-left' : 'text-alignment-left text-right ' }}">
        {{ $itemRowIndex }}
    </td>
    @stack('id_td_end')

    @stack('name_td_start')
    @if (!$hideItems || (!$hideName && !$hideDescription))
        <td
            class="item text {{ app()->getLocale() == 'ar-SA' ? ' text-alignment-left text-left' : 'text-alignment-left text-right ' }}">

            @if (!$hideName)
                @if (isset($item->item) && method_exists($item->item, 'getTranslations'))
                    @foreach ($item->item->getFormattedTranslations('name') as $name)
                        {{ $name }} <br>
                    @endforeach
                @else
                    {{ $item->name }}
                @endif
            @endif

            @if ($item->modifiers)
                @foreach ($item->modifiers as $key => $modifier)
                    <sup>{{ $modifier->name }}{{ $key < count($item->modifiers) - 1 ? ',' : '' }} </sup>
                @endforeach
            @endif

            @if (!$hideDescription)
                @if (!empty($item->description))
                    <span class="small-text">
                        {!! \Illuminate\Support\Str::limit($item->description, 500) !!}
                    </span>
                @endif
            @endif

            @stack('item_custom_fields')
            @stack('item_custom_fields_' . $item->id)
        </td>
    @endif
    @stack('name_td_end')

    @stack('batch_number_td_start')
    @if (!$hideBatchNumber && ($hasBatchNumbers ?? false))
        <td class="batch_number text text-alignment-left text-left">
            @if (method_exists($item->item, 'inventory'))
                {{ $item->item->inventory()->first()?->batch?->number ?? 'N/A' }}
            @else
                N/A
            @endif
        </td>
    @endif
    @stack('batch_number_td_end')

    @stack('expire_date_td_start')
    @if (!$hideExpireDate && ($hasExpireDates ?? false))
        <td class="expire_date text text-alignment-left text-left">
            @if (method_exists($item->item, 'inventory'))
                {{ $item->item->inventory()->first()?->expire_date ?? '-' }}
            @else
                -
            @endif
        </td>
    @endif
    @stack('expire_date_td_end')

    @stack('production_date_td_start')
    @if (!$hideProductionDate && ($hasProductionDates ?? false))
        <td class="production_date text text-alignment-left text-left">
            @if (method_exists($item->item, 'inventory'))
                {{ $item->item->inventory()->first()?->production_date ?? '-' }}
            @else
                -
            @endif
        </td>
    @endif
    @stack('production_date_td_end')

    @stack('quantity_td_start')
    @if (!$hideQuantity)
        <td class="quantity text text-alignment-left text-left">{{ $item->quantity }}</td>
    @endif
    @stack('quantity_td_end')

    @stack('return_quantity_td_start')
    @php
        $collect = collect($returnItems);
        $return_quantity = $collect->sum('quantity', 0);
        $return_sub_total = $collect->sum('sub_total', 0);
        $return_tax = $collect->sum('tax', 0);
        $return_total = $collect->sum('total', 0);
    @endphp
    @if ($enableExhibitionDispatch)
        <td class="quantity text text-alignment-left text-left">{{ $return_quantity }}</td>
    @endif
    @stack('return_quantity_td_end')

    @stack('price_td_start')
    @if (!$hidePrice)
        <td class="price text text-alignment-left text-left">
            <span style="white-space: nowrap;">
            @if (app()->getLocale() == 'ar-SA' && $document->currency_code == 'SAR')
                {{ number_format($item->price, $document->currency->precision) . $document->currency->symbol }}
            @else
                @money($item->price, $document->currency_code, true)
            @endif
        </span>
        </td>
    @endif
    @stack('price_td_end')

    @stack('subtotal_th_start')
    <td
        class="price text text-alignment-left text-left {{ app()->getLocale() == 'ar-SA' ? ' text-alignment-left text-left' : 'text-alignment-left text-right ' }}">
        <span style="white-space: nowrap;">
        @if (app()->getLocale() == 'ar-SA' && $document->currency_code == 'SAR')
            {{ number_format($item->price * $item->quantity - $return_sub_total, $document->currency->precision) . $document->currency->symbol }}
        @else
            @money($item->price * $item->quantity, $document->currency_code, true)
        @endif
    </span>
    </td>
    @stack('subtotal_th_end')

    @if ($enableExhibitionDispatch)

        @stack('return_subtotal_th_start')
        <td
            class="price text text-alignment-left text-left {{ app()->getLocale() == 'ar-SA' ? ' text-alignment-left text-left' : 'text-alignment-left text-right ' }}">
        <span style="white-space: nowrap;">
            @if (app()->getLocale() == 'ar-SA' && $document->currency_code == 'SAR')
                {{ number_format($item->price * $item->quantity - $return_sub_total, $document->currency->precision) . $document->currency->symbol }}
            @else
                @money($item->price * $item->quantity - $return_sub_total, $document->currency_code, true)
            @endif
     </span>

        </td>
        @stack('return_subtotal_th_end')
    @endif


    @if (!$hideDiscount)
        @if (in_array(setting('localisation.discount_location', 'total'), ['item', 'both']))
            @stack('discount_td_start')
            @if ($item->discount_type === 'percentage')
                <td class="discount text text-alignment-left text-left">
                <span style="white-space: nowrap;">

                    {{ $item->discount == 0 ? 0 : $item->discount . ' % ' . $document->currency->symbol . ' ' . ($item->price * $item->discount) / 100 }}
                </span>
                </td>
            @else
                <td class="discount text text-alignment-left text-left">
                <span style="white-space: nowrap;">
                    @if (app()->getLocale() == 'ar-SA' && $document->currency_code == 'SAR')
                        {{ $item->discount == 0 ? 0 : number_format($item->discount, $document->currency->precision) . $document->currency->symbol }}
                    @else
                        @money($item->discount == 0 ? 0 : $item->discount, $document->currency_code, true)
                    @endif
                </span>
                </td>
            @endif
            @stack('discount_td_end')
        @endif
    @endif

    @stack('tax_rate_th_start')
    <td
        class="price text text-alignment-left text-left {{ app()->getLocale() == 'ar-SA' ? ' text-alignment-left text-left' : 'text-alignment-left text-right ' }}">
        @php
            $taxRates = $item->taxes
                ->map(function ($tax) {
                    return $tax->tax->rate;
                })
                ->toArray();

            $totalTaxRate = array_sum($taxRates);
        @endphp

        {{ $totalTaxRate }}%
    </td>
    @stack('tax_rate_th_end')

    {{--    @stack('tax_amount_th_start') --}}
    {{--        <td class="price text text-alignment-left text-left {{app()->getLocale()=='ar-SA'?' text-alignment-left text-left':'text-alignment-left text-right '}}"> --}}
    {{--            @if (app()->getLocale() == 'ar-SA' && $document->currency_code == 'SAR') --}}
    {{--                {{ number_format($item->tax, $document->currency->precision) . $document->currency->symbol}} --}}
    {{--            @else --}}
    {{--                @money($item->tax, $document->currency_code, true) --}}
    {{--            @endif --}}
    {{--        </td> --}}
    {{--    @stack('tax_amount_th_end') --}}



    @stack('tax_td_start')
    @if (!$hideTax)
        <td class="tax text text-alignment-left text-left">
            <span style="white-space: nowrap;">
            @if (app()->getLocale() == 'ar-SA' && $document->currency_code == 'SAR')
                {{ number_format($item->tax, $document->currency->precision) . $document->currency->symbol }}
            @else
                @money($item->tax, $document->currency_code, true)
            @endif
            </span>
        </td>
    @endif
    @stack('tax_td_end')

    @if ($enableExhibitionDispatch)

        @stack('return_tax_td_start')
        @if (!$hideTax)
            <td class="tax text text-alignment-left text-left">
            <span style="white-space: nowrap;">
                @if (app()->getLocale() == 'ar-SA' && $document->currency_code == 'SAR')
                    {{ number_format($item->tax - $return_tax, $document->currency->precision) . $document->currency->symbol }}
                @else
                    @money($item->tax - $return_tax, $document->currency_code, true)
                @endif
            </span>
            </td>
        @endif
        @stack('return_tax_td_end')

    @endif

    @stack('total_td_start')
    @if (!$hideAmount)
        <td class="total text text-alignment-left text-left">
            <span style="white-space: nowrap;">
            @if (app()->getLocale() == 'ar-SA' && $document->currency_code == 'SAR')
                {{ number_format($item->total + $item->tax - $item->discount, $document->currency->precision) . $document->currency->symbol }}
            @else
                @money($item->total + $item->tax - $item->discount, $document->currency_code, true)
            @endif
        </span>
        </td>
    @endif

    @if ($enableExhibitionDispatch)
        @stack('total_td_start')
        @if (!$hideAmount)
            <td class="total text text-alignment-left text-left">
                <span style="white-space: nowrap;">
                @if (app()->getLocale() == 'ar-SA' && $document->currency_code == 'SAR')
                    {{ number_format($item->total + $item->tax - $item->discount - $return_total, $document->currency->precision) . $document->currency->symbol }}
                @else
                    @money($item->total + $item->tax - $item->discount - $return_total, $document->currency_code, true)
                @endif
        </span>
        </td>
        @endif
        @stack('total_td_end')
    @endif
</tr>
