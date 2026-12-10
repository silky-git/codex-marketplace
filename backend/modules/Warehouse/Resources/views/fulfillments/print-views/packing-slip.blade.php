<x-layouts.print>
    <x-slot name="title">
        {{ trans('warehouse::fulfillments.headers.print_picklist') . ': ' . $fulfillment->name }}
    </x-slot>

    <x-slot name="content">
        <style>
            .main {
                padding: .5rem 0;
                border: 0.15rem solid black;
            }

            .header {
                display: flex;
                justify-content: space-between;
                border-bottom: 0.15rem solid black;
                padding: 0 1rem;
            }

            .invoice__title {
                font-weight: bold !important;
            }

            .main__title {
                font-size: x-large;
            }

            .shipping__details {
                display: flex;
                border-bottom: 0.15rem solid black;
            }

            .shipping__details>.box {
                width: 50%;
                padding: 1rem;
            }

            .shipping__details> :first-child {
                border-right: 0.15rem solid black;
            }

            .shipping__details>.box>.title {
                font-size: larger;
                font-weight: bolder;
            }

            .body {
                padding: 1rem 1.5rem;
            }

            table {
                width: 100% !important;
                padding: 1rem;
                border-collapse: collapse;
            }

            thead>tr {
                border-bottom: 0.15rem solid black !important;
            }

            tr {
                padding: 3rem;
                border-bottom: 0.05rem solid black;
            }

            tbody :last-child {
                border-bottom: 0 !important;
            }

            th,
            td {
                padding: .5rem;
            }

            table>thead>tr>th {
                text-align: left;
            }

            footer {
                padding: .5rem;
                border-top: 0.15rem solid black !important;
            }

            footer>.title,
            .personalized__message>.alert__custom>.title {
                font-weight: bold;
            }

            .personalized__message {
                padding: 1rem 1.5rem;
                display: flex;
                justify-content: center;
            }

            .personalized__message>.alert__custom {
                padding: .5rem;
                border: 0.15rem solid black;
                background-color: skyblue;
            }
        </style>
        <main class="main print-template">
            <section class="header">
                <div class="">
                    <h3>{{ company()->name }}</h3>
                    <p>{{ company()->address }}</p>
                    <p>{{ company()->location }}</p>
                    <p>{{ create_joinable_string([company()->email, company()->phone], ' | ') }}</p>
                </div>
                <div class="">
                    <h1 class="main__title">{{ trans('warehouse::fulfillments.columns.packing_slip') }}
                        #{{ $fulfillment->name }}</h1>
                    <h4><span
                            class="invoice__title">{{ trans('warehouse::fulfillments.columns.invoice_number') }}:</span>
                        <span>{{ $fulfillment->document->document_number }}</span>
                    </h4>
                    <h4><span class="invoice__title">{{ trans('warehouse::fulfillments.columns.invoice_date') }}:</span>
                        <span>{{ $fulfillment->prepare_date }}</span>
                    </h4>
                </div>
            </section>
            <section class="shipping__details">
                <div class="box">
                    <p class="title">{{ trans('warehouse::fulfillments.columns.shipped_to') }}:</p>
                    <p>{{ $fulfillment->document->contact_name }}</p>
                    <p>{{ create_joinable_string([$fulfillment->document->contact_phone, $fulfillment->document->contact_email], ' | ') }}
                    </p>
                    <p>{{ $fulfillment->document->contact_address }}</p>
                    <p>{{ create_joinable_string([$fulfillment->document->contact_city, $fulfillment->document->contact_state, $fulfillment->document->contact_country], ',') }}
                    </p>
                </div>
                <div class="box">
                    <p class="title">{{ trans('warehouse::fulfillments.columns.shipped_from') }}:</p>
                    <p>{{ company()->address }}</p>
                    <p>{{ company()->location }}</p>
                </div>
            </section>
            <section class="body">
                <table class="">
                    <thead>
                        <tr>
                            <th>{{ trans('warehouse::fulfillments.columns.item') }}</th>
                            <th>{{ trans('warehouse::fulfillments.columns.pack_name') }}</th>
                            <th>{{ trans('warehouse::fulfillments.columns.uom') }}</th>
                            <th>{{ trans('warehouse::fulfillments.columns.qty_ordered') }}</th>
                            <th>{{ trans('warehouse::fulfillments.columns.qty_shipped') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($fulfillment->items as $item)
                            <tr>
                                <td>{{ $item->name }}</td>
                                <td>
                                    @foreach ($item->pack_unit_items as $pack_unit_item)
                                        @foreach ($pack_unit_item->pack_units as $pack_unit)
                                            <span>{{ $pack_unit->name . ', ' }}</span>
                                        @endforeach
                                    @endforeach
                                </td>
                                <td>
                                    @foreach ($item->pack_unit_items as $pack_unit_item)
                                        @foreach ($pack_unit_item->pack_units as $pack_unit)
                                            <span>{{ $pack_unit->uom . ', ' }}</span>
                                        @endforeach
                                    @endforeach
                                </td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ $item->picked_quantity }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>

            <section class="personalized__message">
                <div class="alert__custom">
                    <span class="title">{{ trans('warehouse::fulfillments.general.note') }}:</span>
                    {{ trans('warehouse::fulfillments.alerts.packing_slip_customer_message_main', [
                        'name' => company()->name,
                        'message' => trans('warehouse::fulfillments.alerts.packing_slip_customer_message_extra', [
                            'percent_off' => '10%',
                            'coupon' => 'AF4K7H78UI',
                        ]),
                    ]) }}
                </div>
            </section>

            <footer class="footer">
                <span class="title">{{ trans('warehouse::fulfillments.general.important') }}: </span>
                {{ trans('warehouse::fulfillments.alerts.packing_slip_footer_main', [
                    'message' => trans('warehouse::fulfillments.alerts.packing_slip_footer_extra', ['phone' => company()->phone]),
                ]) }}
            </footer>
        </main>
    </x-slot>
</x-layouts.print>
