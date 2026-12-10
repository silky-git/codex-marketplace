<x-layouts.print>
    <x-slot name="title">
        {{ trans('warehouse::fulfillments.headers.print_picklist') . ': ' . $fulfillment->name }}
    </x-slot>

    <x-slot name="content">
        <style>
            .main {
                padding: .3rem;
            }
            
            .header {
                display: flex;
                justify-content: space-between;
            }
            
            .list__box {
                border: 0.05rem solid black;
                width: 45%;
                padding-left: 1rem;
            }
            
            .list__details {
                list-style: none;
                padding-left: 0;
                font-size: small;
            }
            
            .list__details>li {
                display: flex;
                gap: 1rem;
            }
            
            .list__details>li>.title {
                font-weight: bold;
            }
            
            .body {
                margin-top: 2rem;
            }
            
            table {
                width: 100% !important;
                padding: 1rem;
                border: 0.05rem solid black;
                border-collapse: collapse;
            }
            tbody{
                font-size: small;
            }
            tr {
                padding: 3rem;
                border-bottom: 0.05rem solid black;
            }
            
            th,
            td {
                padding: .5rem;
            }
            
            table>thead>tr>th {
                text-align: left;
            }
            
            .sku__content {
                display: flex;
                flex-direction: column;
            }
            
            .sku__content>.barcode {}
        </style>
        
        <main class="main print-template">
            <section class="header">
                <div class="list__box">
                    <ul class="list__details">
                        <li>
                            <span class="title"> {{ trans('warehouse::fulfillments.columns.warehouse') }}:</span>
                            <span> {{ $fulfillment->warehouse->name ?? '' }}</span>
                        </li>
                        <li>
                            <span class="title">{{ trans('warehouse::fulfillments.columns.picker') }}:</span>
                            <span> {{ $fulfillment->assignedUserName() ?? '' }} </span>
                        </li>
                        <li>
                            <span class="title">{{ trans('warehouse::fulfillments.columns.invoices') }}:</span>
                            <span>{{ $fulfillment->document->document_number ?? null }}</span>
                        </li>
                        <li>
                            <span class="title">{{ trans('warehouse::fulfillments.columns.ship_by_date') }}:</span>
                            <span> </span>
                        </li>
                    </ul>
                </div>
                <div>
                    <h2>{{ trans('warehouse::fulfillments.columns.picklist') }} #{{ $fulfillment->name }}</h2>
                    <h4>{{ trans('warehouse::fulfillments.columns.date') }}: {{ $fulfillment->prepare_date }}</h4>
                </div>
            </section>
            <section class="body">
                <table class="">
                    <thead>
                        <tr>
                            <th>{{ trans('warehouse::fulfillments.columns.sku') }}</th>
                            <th>{{ trans('warehouse::fulfillments.columns.description') }}</th>
                            <th>{{ trans('warehouse::fulfillments.columns.location') }}</th>
                            <th>{{ trans('warehouse::fulfillments.columns.qty') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($fulfillment->items as $item)
                            <tr>
                                <td>
                                    <div class="sku__content">
                                        <span class="title">{{  $item->name ?? $item->sku }}</span>
                                        <span class="barcode">

                                        </span>
                                    </div>
                                </td>
                                <td>{{ $item->description }}</td>
                                <td>{{ $item->location ?? null }}</td>
                                <td>{{ $item->quantity }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
        </main>
    </x-slot>
</x-layouts.print>