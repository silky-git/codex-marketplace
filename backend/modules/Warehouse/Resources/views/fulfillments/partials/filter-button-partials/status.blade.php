<div class="flex flex-col relative">        
    <button type="button"
    @click="toggleFilterItemTrayStatus('status')"
        class="h-9 flex items-center justify-center px-2 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-purple text-sm font-medium leading-6"
        v-bind:class="{'bg-gray-200' : filter_item_tray_status.status || filter_item_values.status }">
        <span class="">{{ trans('warehouse::fulfillments.filter_buttons.status') }}</span>
    </button>
    <div class="absolute top-10 z-10 w-48 bg-white rounded shadow p-2"
        v-if="filter_item_tray_status.status" style="max-height: 192px; overflow-y: auto;">
        <ul class="p-3 space-y-3 text-sm overflow-y-auto" aria-labelledby="dropdownCheckboxButton">
            @foreach ($statuses as $status_key => $status)                
            <li>
                <div class="flex items-center gap-3">
                <input type="checkbox" 
                        v-bind:checked="'{{ $status_key }}' == filter_item_values.status" 
                        value="{{ $status_key }}"
                        @change="updateCheckboxFilters('status','{{ $status_key }}')" 
                        class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300">
                <label class="ml-2 text-sm font-medium truncate">{{ $status }}</label>
                </div>
            </li>
            @endforeach
        </ul>
        <div class="flex justify-end gap-2">
            <button @click="clearFilter('status')" type="button" class="py-.5 px-1.5 text-xs font-medium text-center text-gray-800">
                <span class="material-icons-outlined">close</span>
            </button>
            <button @click="applyFilter()" type="button" class="py-.5 px-1.5 text-xs font-medium text-center text-green-700">
                <span class="material-icons-outlined">check</span>
            </button>
        </div>
    </div>
</div>