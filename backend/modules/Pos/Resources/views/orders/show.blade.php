<x-layouts.admin>
    <x-slot name="title">
        {{ trans_choice('pos::general.orders', 1) . ': ' . $order->document_number }}
    </x-slot>

    <x-slot name="status">
        <x-show.status status="{{ $order->status }}" background-color="bg-{{ $order->status_label }}"
            text-color="text-text-{{ $order->status_label }}" />
    </x-slot>

    {{-- TODO: fix building the permission names and the text-create in the core to not provide it explicitly here --}}
    <x-slot name="buttons">
        <x-documents.show.buttons type="pos-order" :document="$order" permission-create="create-pos-orders"
            permission-update="update-pos-orders" text-create="{{ trans('general.new') . ' Order' }}" hide-edit />
    </x-slot>

    <x-slot name="moreButtons">
        <x-documents.show.more-buttons type="pos-order" :document="$order" {{-- hide-Button-Statuses --}} hide-button-duplicate
            hide-button-share hide-button-email />
    </x-slot>

    @push('picklist_end')

        <x-show.accordion type="transactions">
            <x-slot name="head">
                <x-show.accordion.head title="{{ trans_choice('general.transactions', 2) }}" />
            </x-slot>

            <x-slot name="body">
                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">
                            <x-table.th class="w-4/12 sm:w-4/12">
                                <x-slot name="first">
                                    <x-sortablelink column="date" title="{{ trans('general.date') }}" :query="['filter' => 'active, visible']"
                                        :arguments="['class' => 'col-aka', 'rel' => 'nofollow']" />
                                </x-slot>
                                <x-slot name="second">
                                    <x-sortablelink column="number" title="{{ trans_choice('general.numbers', 1) }}" />
                                </x-slot>
                            </x-table.th>

                            <x-table.th class="w-3/12 hidden sm:table-cell">
                                {{ trans_choice('general.amount', 1) }}
                            </x-table.th>

                            <x-table.th class="w-5/12  sm:table-cell">
                                {{ trans_choice('pos::pos.payment_method', 1) }}
                            </x-table.th>

                            @php
                             // Check if any transaction has a non-empty mada_approved_ref
                            $hasMadaApprovedRef = $order->transactions->contains(function ($transaction) {
                                return !empty($transaction->mada_approved_ref);
                            });
                            @endphp

                            @if($hasMadaApprovedRef)
                            <x-table.th class="w-5/12  sm:table-cell">
                                {{ trans('pos::pos.approved_code') }}
                            </x-table.th>
                            @endif

                        </x-table.tr>
                    </x-table.thead>

                    <x-table.tbody>
                        @foreach ($order->transactions as $item)

                            <x-table.tr data-table-list
                                class="relative flex items-center border-b hover:bg-gray-100 px-1 group">
                                <x-table.td class="w-4/12 sm:w-4/12">
                                    <x-slot name="first" class="font-bold truncate" override="class">
                                        <x-date date="{{ $item->created_at }}" />
                                    </x-slot>
                                    <x-slot name="second">
                                        {{ $item->number }}
                                    </x-slot>
                                </x-table.td>

                                <x-table.td class="w-3/12  sm:table-cell">
                                    {{ $item->amount }}
                                </x-table.td>

                                <x-table.td class="w-5/12  sm:table-cell">
                                    {{ !str_contains(trans('super-reports.' . $item->payment_method), 'super-reports.')
                                        ? trans('super-reports.' . $item->payment_method)
                                        : trans('pos::pos.cash') }}
                                </x-table.td>

                                @if(!empty($item->mada_approved_ref))
                                <x-table.td class="w-5/12  sm:table-cell">
                                    {{ $item->mada_approved_ref }}
                                </x-table.td>
                                @endif

                            </x-table.tr>
                        @endforeach
                    </x-table.tbody>
                </x-table>
            </x-slot>
        </x-show.accordion>

    @endpush
    <x-slot name="content">

        {{--        TODO: adjust the totals to correctly show the paid amount and change --}}
        @if ($order->status == 'draft')
            <x-documents.show.content type="pos-order" :document="$order" hide-receive hide-schedule hide-children
                hide-due-at hide-header-due-at hide-button-received hide-email hide-get-paid :enable-exhibition-dispatch="$enableExhibitionDispatch"
                permission-update="update-credit-debit-notes-credit-notes" />
        @else
            <x-documents.show.content type="pos-order" :document="$order" hide-receive hide-make-payment hide-schedule
                hide-children hide-due-at hide-header-due-at hide-button-received hide-email :enable-exhibition-dispatch="$enableExhibitionDispatch"
                hide-get-paid permission-update="update-credit-debit-notes-credit-notes" />
        @endif

    </x-slot>

    @push('stylesheet')
        <link rel="stylesheet" href="{{ asset('public/css/print.css?v=' . version('short')) }}" type="text/css">
    @endpush

    <x-documents.script type="pos-order" />
</x-layouts.admin>
