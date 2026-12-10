<x-layouts.print>
    <x-slot name="title">
        {{ trans('general.print') }}
    </x-slot>
    <x-slot name="content"> 
        @foreach ($itemsList as $item )
            <div class="col-100 mt-5" style="padding-bottom: 15px">

                {{-- Name --}}
                @if(setting('inventory.barcode_with_name'))
                    <div class="text-monospace text-center">
                        {{ $item['name'] }}
                    </div>
                @endif

                {{-- Image --}}
                <div class="text-center">
                    <img src="{{ $item['barcode']  ? Storage::url($item['barcode']->id) : asset('modules/Inventory/Resources/assets/img/barcode/code_128.png') }}" class="image-style">
                </div>

                {{-- Barcode number --}}
                <div class="text-monospace text-center">
                    {{ $item['item']->inventory()->value('barcode') ?? 'brcd123456789' }}
                </div> 

                {{-- Price --}}
                @if(setting('inventory.barcode_with_price'))
                <div class="text-monospace text-center">
                    <x-money amount="{{ $item['sale_price_with_tax'] }}" currency="{{ setting('default.currency_code') ?? 'SR' }}" convert />
                </div>
                @endif

            </div>
        @endforeach

    </x-slot>
</x-layout-print>