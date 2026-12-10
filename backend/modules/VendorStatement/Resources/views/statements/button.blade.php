@stack('vendor_statement_button_start')
<a href="{{ route('vendor-statement.statement.show', $vendor['vendor']->id) }}"
   class="px-3 py-1.5 mb-3 sm:mb-0 bg-gray-100 hover:bg-gray-200 rounded-xl text-sm font-medium leading-6">
    {{ trans('vendor-statement::general.statement') }}
</a>
@stack('vendor_statement_button_end')
