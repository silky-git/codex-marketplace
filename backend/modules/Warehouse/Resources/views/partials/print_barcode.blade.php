<x-layouts.print>
    <x-slot name="title">
        {{ trans('warehouse::general.print_barcode') }}
    </x-slot>
    <x-slot name="content">
        @for ($i = 0; $i <= 10; $i++)
            <div class="mt-5 col-100 ">
                <div class="text-center">
                    <img src="{{ $barcode ? Storage::url($barcode->id) : asset('img/barcode/code_39.png') }}"
                        class="image-style">
                </div>
                <div class="text-center text-monospace">
                    {{ $item->code ?? 'brcd-123-456-789' }}
                </div>
            </div>
        @endfor
    </x-slot>
</x-layout-print>
