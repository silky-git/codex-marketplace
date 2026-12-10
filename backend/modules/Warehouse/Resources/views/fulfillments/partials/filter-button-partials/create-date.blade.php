<div class="flex flex-col relative">        
    <button type="button"
    @click="toggleFilterItemTrayStatus('create_date')"
        class="h-9 flex items-center justify-center px-2 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-purple text-sm font-medium leading-6"
        v-bind:class="{'bg-gray-200' : filter_item_tray_status.create_date || filter_item_values.create_date }">
        <span class="">{{ trans('warehouse::fulfillments.filter_buttons.create_date') }}</span>
    </button>
    <div class="absolute top-10 z-10 w-48 bg-white rounded shadow p-2"
        v-if="filter_item_tray_status.create_date" style="max-height: 192px; overflow-y: auto;">
        <ul class="p-3 space-y-3 text-sm overflow-y-auto" aria-labelledby="dropdownCheckboxButton">                     
            <li >
                <div class="flex flex-col space-y-2">
                    <input type="datetime-local" 
                        v-model="filter_item_values.create_date"
                        class="w-full text-sm px-1.5 py-1 mt-1 rounded-lg border border-light-gray text-black 
                            placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple">                 
                </div>
            </li>
        </ul>
        <div class="flex justify-end gap-2">
            <button @click="clearFilter('create_date')" type="button" class="py-.5 px-1.5 text-xs font-medium text-center text-gray-800">
                <span class="material-icons-outlined">close</span>
            </button>
            <button @click="applyFilter()" type="button" class="py-.5 px-1.5 text-xs font-medium text-center text-green-700">
                <span class="material-icons-outlined">check</span>
            </button>
        </div>
    </div>
</div>