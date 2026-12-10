<x-table.tr
    class="flex items-center px-1"
    v-for="(row, index) in form.items"
    v-bind:index="index">
    <x-table.td class="w-3/12">
        <x-form.group.select
            name="account_id"
            :options="$accounts"
            v-model="row.account_id = $event"
            model="row.account_id"
            group />
    </x-table.td>

    <x-table.td class="w-4/12">
        <x-form.group.text
            name="note"
            v-model="row.notes" />
    </x-table.td>

    <x-table.td class="w-2/12">
        <x-form.group.money
            name="debit"
            v-disabled="row.has_credit"
            value="0"
            v-model="row.debit"
            :currency="$currency"
            change="row.debit = $event; onCalculateJournal"
            v-error="form.errors.get('items.' + index + '.debit')" />
    </x-table.td>

    <x-table.td class="w-2/12">
        <x-form.group.money
            name="credit"
            v-disabled="row.has_debit"
            value="0"
            v-model="row.credit"
            :currency="$currency"
            change="row.credit = $event; onCalculateJournal"
            v-error="form.errors.get('items.' + index + '.credit')" />
    </x-table.td>

    <x-table.td class="w-1/12 px-2 flex justify-center items-center">
        <x-button
            type="button"
            class="p-1.5  mb-3 mx-2  sm:mb-0 rounded-xl text-xs font-medium leading-3 bg-red hover:bg-red-700 text-white disabled:bg-red-100"
            override="class"
            :title="trans('general.delete')"
            v-on:click="onDeleteItem(index)">
            <span class="material-icons-outlined ">delete</span>
        </x-button>
    </x-table.td>
</x-table.tr>
@push('css')
<style>
  .v-money {
    width: 100%;
    border-radius: 0.5rem;
    font-size: 0.85rem;
  }
</style>
@endpush()
