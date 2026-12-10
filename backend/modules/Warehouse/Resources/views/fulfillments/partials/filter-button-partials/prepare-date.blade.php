<div class="flex flex-col relative">        
    <button type="button"
    @click="toggleFilterItemTrayStatus('prepare_date')"
        class="h-9 flex items-center justify-center px-2 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-purple text-sm font-medium leading-6"
        v-bind:class="{'bg-gray-200' : filter_item_tray_status.prepare_date || filter_item_values.prepare_date || filter_custom.prep_tray }">
        <span class="">{{ trans('warehouse::fulfillments.filter_buttons.prep_date') }}</span>
    </button>
    <div class="absolute top-10 z-10 w-48 bg-white rounded shadow p-2"
        v-if="filter_item_tray_status.prepare_date" style="max-height: 192px; overflow-y: auto;">
        <ul class="p-3 space-y-3 text-sm overflow-y-auto" aria-labelledby="dropdownCheckboxButton">               
            <li>
                <div class="flex items-center gap-3">
                <input type="checkbox" 
                        v-bind:checked="'today' == filter_item_values.prepare_date" 
                        value="today"
                        @change="updateCheckboxFilters('prepare_date','today')" 
                        class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300">
                <label class="ml-2 text-sm font-medium truncate">{{ trans('warehouse::fulfillments.date_filters.today') }}</label>
                </div>
            </li>
            <li>
                <div class="flex items-center gap-3">
                <input type="checkbox" 
                        v-bind:checked="'this_week' == filter_item_values.prepare_date" 
                        value="this_week"
                        @change="updateCheckboxFilters('prepare_date','this_week')" 
                        class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300">
                <label class="ml-2 text-sm font-medium truncate">{{ trans('warehouse::fulfillments.date_filters.this_week') }}</label>
                </div>
            </li>
            <li>
                <div class="flex items-center gap-3">
                <input type="checkbox" 
                        v-bind:checked="'this_month' == filter_item_values.prepare_date" 
                        value="this_month"
                        @change="updateCheckboxFilters('prepare_date','this_month')" 
                        class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300">
                <label class="ml-2 text-sm font-medium truncate">{{ trans('warehouse::fulfillments.date_filters.this_month') }}</label>
                </div>
            </li>
            <li>
                <div class="flex items-center gap-3">
                <input type="checkbox" 
                        v-bind:checked="'this_year' == filter_item_values.prepare_date" 
                        value="this_year"
                        @change="updateCheckboxFilters('prepare_date','this_year')" 
                        class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300">
                <label class="ml-2 text-sm font-medium truncate">{{ trans('warehouse::fulfillments.date_filters.this_year') }}</label>
                </div>
            </li>
            <li>
                <div class="flex items-center gap-3">
                <input type="checkbox" 
                        v-bind:checked="filter_custom.prep_tray" 
                        v-model="filter_custom.prep_tray"
                        class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300">
                <label class="ml-2 text-sm font-medium truncate">{{ trans('warehouse::fulfillments.date_filters.custom') }}</label>
                </div>
            </li>
            <li v-if="filter_custom.prep_tray">
                <div class="flex flex-col space-y-2">
                    <label class="ml-2 text-sm font-medium truncate">{{ trans('warehouse::fulfillments.date_filters.date_from') }}</label>
                    <input type="datetime-local" 
                        v-model="filter_custom.prep_date_from"
                        class="w-full text-sm px-1.5 py-1 mt-1 rounded-lg border border-light-gray text-black 
                            placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple">
                    <label class="ml-2 text-sm font-medium truncate">{{ trans('warehouse::fulfillments.date_filters.date_to') }}</label>
                    <input type="datetime-local" 
                        v-model="filter_custom.prep_date_to"
                        class="w-full text-sm px-1.5 py-1 mt-1 rounded-lg border border-light-gray text-black 
                            placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple">
                </div>
            </li>
        </ul>
        <div class="flex justify-end gap-2">
            <button @click="clearFilter('prepare_date')" type="button" class="py-.5 px-1.5 text-xs font-medium text-center text-gray-800">
                <span class="material-icons-outlined">close</span>
            </button>
            <button @click="applyFilter()" type="button" class="py-.5 px-1.5 text-xs font-medium text-center text-green-700">
                <span class="material-icons-outlined">check</span>
            </button>
        </div>
    </div>
</div>