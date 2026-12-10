
<span v-if="row.status == 'un_picked'" class="px-2.5 py-1 text-xs font-medium rounded-xl bg-gray-200">
    {{ trans('warehouse::fulfillments.status.fulfillments.un_picked') }}
</span>
<span v-if="row.status == 'partially_picked'" class="px-2.5 py-1 text-xs font-medium rounded-xl bg-blue-200">
    {{ trans('warehouse::fulfillments.status.fulfillments.partially_picked') }}
</span>
<span v-if="row.status == 'picked'" class="px-2.5 py-1 text-xs font-medium rounded-xl bg-blue-400">
    {{ trans('warehouse::fulfillments.status.fulfillments.picked') }}
</span>
<span v-if="row.status == 'issue'" class="px-2.5 py-1 text-xs font-medium rounded-xl bg-red-400">
    {{ trans('warehouse::fulfillments.status.fulfillments.issue') }}
</span>
<span v-if="row.status == 'packed'" class="px-2.5 py-1 text-xs font-medium rounded-xl bg-green-400">
    {{ trans('warehouse::fulfillments.status.fulfillments.packed') }}
</span>
<span v-if="row.status == 'shipped'" class="px-2.5 py-1 text-xs font-medium rounded-xl bg-green">
    {{ trans('warehouse::fulfillments.status.fulfillments.shipped') }}
</span>
