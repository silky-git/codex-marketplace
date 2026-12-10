

    <x-index.container>

{{--        @if ((! $hideSearchString) && (! $hideBulkAction))--}}
{{--        <x-index.search--}}
{{--            search-string="{{ $searchStringModel }}"--}}
{{--            bulk-action="{{ $bulkActionClass }}"--}}
{{--            route="{{ $searchRoute }}"--}}
{{--        />--}}
{{--        @elseif ((! $hideSearchString) && $hideBulkAction)--}}
{{--        <x-index.search--}}
{{--            search-string="{{ $searchStringModel }}"--}}
{{--            route="{{ $searchRoute }}"--}}
{{--        />--}}
{{--        @elseif ($hideSearchString && (! $hideBulkAction))--}}
{{--        <x-index.search--}}
{{--            bulk-action="{{ $bulkActionClass }}"--}}
{{--            route="{{ $searchRoute }}"--}}
{{--        />--}}
{{--        @endif--}}

        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="p-4">
                    <div class="flex items-center">
                        <input id="checkbox-all-search" type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:focus:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <label for="checkbox-all-search" class="sr-only">checkbox</label>
                    </div>
                </th>
                <th scope="col" class="px-6 py-3">
                    {{trans_choice('marketplace::customer-group.name',2)}}
                </th>
                <th scope="col" class="px-6 py-3">

                    {{trans_choice('marketplace::customer-group.note',2)}}
                </th>
                <th scope="col" class="px-6 py-3">

                    {{trans_choice('marketplace::customer-group.discount_value',2)}}
                </th>

                <th scope="col" class="px-6 py-3">

                    {{trans_choice('marketplace::customer-group.members',2)}}
                </th>

                <th scope="col" class="px-6 py-3">

                    {{trans_choice('marketplace::customer-group.actions',2)}}
                </th>

            </tr>
            </thead>
            <tbody>
            @foreach($contacts as $single)
            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                <td class="w-4 p-4">
                    <div class="flex items-center">
                        <input id="checkbox-table-search-1" type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:focus:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <label for="checkbox-table-search-1" class="sr-only">checkbox</label>
                    </div>
                </td>

                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    {{$single->name}}
                </th>
                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    {{$single->note}}
                </th>

                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    {{$single->discount_value}}
                </th>


                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    @if(count($single->customers) > 0)
                       @foreach($single->customers as $customer)
                         {{$customer->name}} ,
                       @endforeach
                    @else
                        {{trans_choice('marketplace::customer-group.no_customers',2)}}
                    @endif
                </th>


                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">

                    @foreach($single->getLineActionsAttribute() as $action)
                    @if($action['type']=="delete")
                            <form
                                action="{{route('marketplace.customer-group.destroy',$single->id)}}"
                                method="post">
                                {{ csrf_field() }}
                                {{ method_field('delete') }}
                                <button type="submit" class="relative bg-white hover:bg-gray-100 border py-0.5 px-1 cursor-pointer index-actions"><span class="material-icons-outlined text-purple text-lg">
                                         {{ $action['icon'] }}</span></button>
                            </form>
                    @else
                        <a href="{{ $action['url'] }}" class="relative bg-white hover:bg-gray-100 border py-0.5 px-1 cursor-pointer index-actions" {!! $action['attributes'] ?? null !!}>
                    <span class="material-icons-outlined text-purple text-lg">
                        {{ $action['icon'] }}
                    </span>

                        <div class="inline-block absolute invisible z-20 py-1 px-2 text-sm font-medium text-gray-900 bg-white rounded-lg border border-gray-200 shadow-sm whitespace-nowrap opacity-0 tooltip-content -top-10 -left-2" data-tooltip-placement="top">
                            <span>{{ $action['title'] }}</span>
                            <div class="absolute w-2 h-2 -bottom-1 before:content-[' '] before:absolute before:w-2 before:h-2 before:bg-white before:border-gray-200 before:transform before:rotate-45 before:border before:border-t-0 before:border-l-0" data-popper-arrow></div>
                        </div>
                    </a>
                        @endif
                    @endforeach
                </th>
            </tr>
            @endforeach

            </tbody>
        </table>
        <x-pagination :items="$contacts" />
    </x-index.container>

