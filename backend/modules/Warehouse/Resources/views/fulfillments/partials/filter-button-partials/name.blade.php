<div class="flex flex-col relative">        
    <button type="button"
    @click="toggleFilterItemTrayStatus('name')"
        class="h-9 flex items-center justify-center px-2 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-purple text-sm font-medium leading-6"
        v-bind:class="{'bg-gray-200' : filter_item_tray_status.name || filter_item_values.name }">
        <span class="">{{ trans('warehouse::fulfillments.filter_buttons.name') }}</span>
    </button>
    <div class="absolute top-10 z-10 w-48 bg-white rounded shadow p-2 text-sm space-y-3"
        v-if="filter_item_tray_status.name" style="max-height: 192px; overflow-y: auto;">
            <div class="flex items-center gap-3">
                <input type="text" 
                    v-model="filter_item_values.name"
                    class="w-full text-sm px-1.5 py-1 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple">
            </div>
            <div class="flex justify-end gap-2">
                <button @click="clearFilter('name')" type="button" class="py-.5 px-1.5 text-xs font-medium text-center text-gray-800">
                    <span class="material-icons-outlined">close</span>
                </button>
                <button @click="applyFilter()" type="button" class="py-.5 px-1.5 text-xs font-medium text-center text-green-700">
                    <span class="material-icons-outlined">check</span>
                </button>
            </div>
    </div>
</div>