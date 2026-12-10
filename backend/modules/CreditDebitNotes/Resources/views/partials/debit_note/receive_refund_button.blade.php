<x-button
    @click="onRefund"
    id="button-receive-refund"
    kind="custom" class="{{ theme_btn_primary() }}"
>
    {{ trans('credit-debit-notes::debit_notes.receive_refund') }}
</x-button>
