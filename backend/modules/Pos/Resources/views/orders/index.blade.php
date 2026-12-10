<x-layouts.admin>
    <x-slot name="title">
        {{ trans_choice('pos::general.orders', 2) }}
    </x-slot>

    <x-slot name="favorite"
            :title="trans_choice('pos::general.orders', 2)"
            icon="description"
            route="pos.orders.index"
    ></x-slot>

    <x-slot name="buttons">
        <x-documents.index.buttons
            type="pos-order"
            check-create-permission
            hide-create
            hide-edit
        />
    </x-slot>

    <x-slot name="moreButtons">
        <x-documents.index.more-buttons type="pos-order"
        hide-export
        />
    </x-slot>

    {{--TODO: fix getting page in the App\Traits\ViewComponents
    replace dashes with undescore
    --}}
    <x-slot name="content">
        <x-documents.index.content
            type="pos-order"
            page="orders"
            :documents="$orders"
            active-tab="pos-order"
            hide-due-at
            hide-button-duplicate
            hide-import
            hide-recurring-templates
            hide-orders-templates
            text-modal-delete="pos::general.orders"
            url-docs-path="https://acc.silkysystems.com/docs/app-manual/point-of-sale/pos"
            create-route="pos.pos"
            bulk-action-class="Modules\Pos\BulkActions\Orders"
        />
    </x-slot>

    <x-documents.script type="pos-order" />
</x-layouts.admin>
