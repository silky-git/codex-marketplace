<x-layouts.admin>
    <x-slot name="title">{{ trans('warehouse::fulfillments.page_titles.pending') . ' : ' . $fulfillment->name }}
    </x-slot>

    <x-slot name="content">
        <x-index.container>

            <x-form id="fulfillment" method="PATCH"
                action="{{ route('warehouse.fulfillment.updatePending', ['fulfillment' => $fulfillment->id]) }}"
                :model="$fulfillment">

                <x-form.section>
                    <x-slot name="body">
                        <div class="sm:col-span-6 space-y-2 max-w-sm">
                            <div>
                                <label class="text-black text-sm font-medium">
                                    {{ trans('warehouse::fulfillments.columns.status') }}
                                    <span class="text-red ltr:ml-1 rtl:mr-1">*</span></label>
                                <select name="status" required disabled v-model="form.status"
                                    class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple">
                                    @foreach ([\Modules\Warehouse\Enums\DocumentFulfillmentsStatus::READY_PICKING->value =>  __('warehouse::fulfillments.status.fulfillments.ready_for_picking')] as $key => $type)
                                        <option selected value="{{ $key }}"> {{ $type }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <x-form.group.select name="assigned_user_id"
                                label="{{ trans('warehouse::fulfillments.components.asgn_user') }}" :options="$users"
                                :selected="$fulfillment->assigned_user_id" />
                        </div>
                    </x-slot>
                </x-form.section>

                @canany(['create-warehouse-fulfillment', 'update-warehouse-fulfillment'])
                    <x-form.section class="mb-8">
                        <x-slot name="foot">
                            <div class="max-w-sm">
                                <x-form.buttons cancel-route="warehouse.fulfillment.index" />
                            </div>
                        </x-slot>
                    </x-form.section>
                @endcanany

            </x-form>
        </x-index.container>


    </x-slot>

    <x-script folder="warehouse" file="fulfillment-pending" />
</x-layouts.admin>
