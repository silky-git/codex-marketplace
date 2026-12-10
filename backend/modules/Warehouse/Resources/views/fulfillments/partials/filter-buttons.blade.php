<div class="hidden lg:flex my-auto justify-end gap-2 relative">
    <div v-show="filter_tray_status" class="flex my-auto gap-2" v-bind:class="{'transition ease-in-out delay-150' : filter_tray_status}">
        @include('warehouse::fulfillments.partials.filter-button-partials.name')
        @include('warehouse::fulfillments.partials.filter-button-partials.prepare-date')
        @include('warehouse::fulfillments.partials.filter-button-partials.assigned-user')
        @include('warehouse::fulfillments.partials.filter-button-partials.status')
        @include('warehouse::fulfillments.partials.filter-button-partials.create-date')
    </div>
    
    <button @click="toggleFilterTray()" class="relative h-9 flex items-center justify-center px-2 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-purple text-sm font-medium leading-6">
        <span v-if="getFilterCount > 0" class="absolute -right-1 -top-1 inline-flex justify-center items-center ml-2 w-4 h-4 text-xs font-semibold text-blue-800 bg-blue-200 rounded-full"
            v-text="getFilterCount">
          </span>
        <span v-if="!filter_tray_status" class="material-icons-outlined">filter_list</span>
        <span v-else class="material-icons-outlined">close</span>       
    </button>

    <a v-if="getFilterCount > 0 && filter_tray_status" href="{{ route('warehouse.fulfillment.index', ['company_id' => company_id()]) }}"
        class="absolute -top-6 right-3 bg-gray-100 text-gray-800 text-xs font-medium inline-flex items-center px-1 py-0.5 rounded mr-2">
        {{ trans('warehouse::fulfillments.date_filters.clear_filters') }}
      </a>    
</div>

