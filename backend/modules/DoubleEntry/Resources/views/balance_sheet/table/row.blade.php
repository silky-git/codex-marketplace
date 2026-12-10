<tr>
    <td class="border border-slate-300 px-6 py-3">
        <b>{{ trans($type->name) }}<b>
                <button type="button" class="leading-none align-text-top" onClick="toggleSub('type-{{ $type->id }}', event)">
                    <span class="material-icons transform transition-all text-lg leading-none">navigate_next</span>
                </button>
    </td>
    <td class="border border-slate-300 px-6 py-3">
        @money($type->total, setting('default.currency'), true)
    </td>
</tr>
@foreach($class->de_accounts[$type->id] as $account)
    <tr data-collapse="type-{{ $type->id }}" class="active-collapse">
        <td  class="border border-slate-300 px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
            {!! $account->name_linked_general_ledger !!}
        </td>
        <td  class="border border-slate-300 px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
            @money($account->de_balance, setting('default.currency'), true)
        </td>
    </tr>
@endforeach
