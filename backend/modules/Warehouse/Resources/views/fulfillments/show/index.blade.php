<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('warehouse::fulfillments.name', 1) . ' : ' . $fulfillment->name }}</x-slot>

    <x-slot name="content">
        <x-index.container>
            <section class="w-full mb-2 space-y-1">
                <div>
                    @include('warehouse::fulfillments.partials.show.badge')
                </div>
                <p class="text-xs"> {{ $formatted_prepare_date }} from <a
                        class="underline-offset-1 hover:underline decoration-dashed"
                        @if ($fulfillment->document_type == 'Modules\Inventory\Models\TransferOrder')
                         href="{{ route('inventory.transfer-orders.show', $fulfillment->document->id) }}">
                        @else
                        href="{{ route('sales-purchase-orders.sales-orders.show', [
                            'sales_order' => $fulfillment->document->id,
                            'company_id' => company_id(),
                        ]) }}"> @endif
                        {{ $fulfillment->document->type . ' : ' . $fulfillment->document->document_number }}</a> </p>
            </section>
            <section class="w-full gap-6 flex">
                <main class="flex flex-col space-y-3 w-8/12">
                    {{-- Order Items --}}
                    @include('warehouse::fulfillments.partials.show.picklist')
                    {{-- Order Items Ends --}}
                    {{-- Pack Units --}}
                    @include('warehouse::fulfillments.partials.show.pack-units')
                    {{-- Pack Units Ends --}}
                    {{-- Timeline --}}
                    @include('warehouse::fulfillments.partials.show.timeline')
                    {{-- Timeline Ends --}}
                </main>
                <aside class="flex flex-col space-y-3 w-4/12">
                    {{-- Aside --}}
                    @include('warehouse::fulfillments.partials.show.aside')
                    {{-- Aside Ends --}}
                </aside>
            </section>
        </x-index.container>
    </x-slot>
    <x-script folder="warehouse" file="fulfillment-show" />
</x-layouts.admin>
