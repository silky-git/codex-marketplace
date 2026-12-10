<dl class="sm:col-span-6 border-b border-gray-200 divide-y divide-gray-200">
    <div class="py-3 flex justify-between text-sm font-medium">
        <dt class="text-gray-500">{{ trans('general.name') }}</dt>
        <dd class="text-gray-900">{{ $deduction->pay_item->pay_item }}</dd>
    </div>

    <div class="py-3 flex justify-between text-sm font-medium">
        <dt class="text-gray-500">{{ trans('general.amount') }}</dt>
        <dd class="text-gray-900">@money($deduction->amount, setting('default.currency'), true)</dd>
    </div>

    <div class="py-3 flex justify-between text-sm font-medium">
        <dt class="text-gray-500">{{ trans('general.description') }}</dt>
        <dd class="text-gray-900">{{ $deduction->description }}</dd>
    </div>
</dl>