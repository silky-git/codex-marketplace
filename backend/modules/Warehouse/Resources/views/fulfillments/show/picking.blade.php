<x-layouts.admin>
    <x-slot name="title">{{ trans('warehouse::fulfillments.page_titles.picking') . ' : ' . $fulfillment->name }}
    </x-slot>

    <x-slot name="content">
        <x-index.container>
            @if (is_null($fulfillment->assigned_user_id))
                <div class="flex p-4 text-sm text-blue-700 bg-blue-100 rounded-lg dark:bg-blue-200 dark:text-blue-800 mb-8"
                    role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor"
                        viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="sr-only">Info</span>
                    <div>
                        {{ trans('warehouse::fulfillments.alerts.picking_page_not_assigned_note') }}
                    </div>
                </div>
            @endif

            @if (!is_null($fulfillment->assigned_user_id) && user_id() !== $fulfillment->assigned_user_id)
                <div class="flex p-4 text-sm text-blue-700 bg-blue-100 rounded-lg dark:bg-blue-200 dark:text-blue-800 mb-8"
                    role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor"
                        viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="sr-only">Info</span>
                    <div>
                        {{ trans('warehouse::fulfillments.alerts.picking_page_assigned_note', ['Name' => $fulfillment->assignedUserName()]) }}
                    </div>
                </div>
            @endif
            @can('update-warehouse-fulfillment')
                @if ($fulfillment->permissions->can_be_ready_to_pick)
                    <div class="flex justify-end">
                        <x-link kind="primary"
                            href="{{ route('warehouse.fulfillment.proceedToAction', [
                                'fulfillment' => $fulfillment->id,
                                'status' => \Modules\Warehouse\Enums\DocumentFulfillmentsStatus::PICKING->value,
                            ]) }}">
                            {{ trans('warehouse::fulfillments.buttons.start_picking') }}
                        </x-link>
                    </div>
                @endif

                @if ($fulfillment->permissions->can_be_picked)
                    <div class="flex justify-end gap-4 mb-2">
                        <div class="flex flex-col">
                            <div class="flex">
                                <input
                                    class="w-full text-sm px-3 py-2 rounded-l-lg border text-black 
                                placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple"
                                    v-bind:class="{'border-red' : barcode_error , 'border-light-gray' : !barcode_error, 'border-green': barcode_success }"
                                    name="barcode" v-model="barcode" v-bind:disabled="barcode_loading"
                                    @keyup.enter="scanBarcode()" type="text" autocomplete="off">
                                <button type="button" @click="scanBarcode()" @keyup.enter="scanBarcode()"
                                    v-bind:disabled="barcode_loading"
                                    class="relative flex items-center justify-center bg-schemeSecondary-green hover:bg-schemeTertiary-green text-white
                                        px-3 py-2 text-base rounded-r-lg disabled:bg-green-100 my-auto">
                                    <span v-if="!barcode_loading" class="material-icons-outlined">
                                        qr_code_scanner
                                    </span>
                                    <span v-if="barcode_loading" class="material-icons-outlined animate-spin">
                                        autorenew
                                    </span>
                                </button>
                            </div>
                            <span class="block text-xs whitespace-normal invalid-feedback text-red" v-if="barcode_error"
                                v-html="barcode_error">
                            </span>
                            <span class="block text-xs whitespace-normal invalid-feedback text-green" v-if="barcode_success"
                                v-html="barcode_success">
                            </span>
                        </div>
                    </div>
                @endif
            @endcan

            <x-form id="fulfillment" method="PATCH"
                action="{{ route('warehouse.fulfillment.updatePicking', ['fulfillment' => $fulfillment->id]) }}"
                :model="$fulfillment">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans_choice('warehouse::general.items', 2) }}" />
                    </x-slot>

                    <x-slot name="body">
                        <div class="sm:col-span-6">
                            <x-table>
                                <x-table.thead>
                                    <x-table.tr class="flex items-center px-1">
                                        <x-table.th class="hidden w-2/12 sm:table-cell">
                                            {{ trans('warehouse::fulfillments.columns.item_name') }}
                                        </x-table.th>

                                        <x-table.th class="hidden w-2/12 text-center sm:table-cell">
                                            {{ trans('warehouse::fulfillments.columns.warehouse') }}
                                        </x-table.th>

                                        <x-table.th class="hidden w-1/12 text-center sm:table-cell">
                                            {{ trans('warehouse::fulfillments.columns.status') }}
                                        </x-table.th>

                                        <x-table.th class="hidden w-1/12 text-center sm:table-cell">
                                            {{ trans('warehouse::fulfillments.columns.qty') }}
                                        </x-table.th>

                                        <x-table.th class="hidden w-2/12 text-center sm:table-cell">
                                            {{ trans('warehouse::fulfillments.columns.picked_qty') }}
                                        </x-table.th>

                                        <x-table.th class="hidden w-3/12 text-center sm:table-cell">
                                            {{ trans('warehouse::fulfillments.columns.issue_note') }}
                                        </x-table.th>

                                        <x-table.th class="hidden w-1/12 text-center sm:table-cell">
                                            {{ trans('warehouse::fulfillments.columns.picked') }}
                                        </x-table.th>

                                        <x-table.th class="hidden w-1/12 text-center sm:table-cell">
                                            {{ trans('warehouse::fulfillments.columns.issue') }}
                                        </x-table.th>
                                    </x-table.tr>
                                </x-table.thead>

                                <x-table.tbody>
                                    <x-table.tr data-table-list
                                        class="relative flex items-center px-1 border-b hover:bg-gray-100 group"
                                        v-for="(row, index) in form.items" ::key="row.id">

                                        <x-table.td class="hidden w-2/12 sm:table-cell">
                                            <div>
                                                <span> @{{ row.name }}</span>
                                            </div>
                                        </x-table.td>

                                        <x-table.td class="hidden w-2/12 sm:table-cell">
                                            <div>
                                                <span> @{{ row.location_name }}</span>
                                            </div>
                                        </x-table.td>

                                        <x-table.td class="hidden w-1/12 sm:table-cell">
                                            @include('warehouse::fulfillments.partials.picking-status-badge')
                                        </x-table.td>

                                        <x-table.td class="hidden w-1/12 sm:table-cell">
                                            <div>
                                                <span> @{{ row.quantity }}</span>
                                            </div>
                                        </x-table.td>

                                        <x-table.td class="hidden w-2/12 sm:table-cell">
                                            <div class="flex flex-col">
                                                @if ($fulfillment->permissions->can_be_picked)
                                                    <input
                                                        class="picked_quantity w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple"
                                                        data-item="picked_quantity" required="required"
                                                        name="items[][picked_quantity]" v-model="row.picked_quantity"
                                                        type="number" autocomplete="off"
                                                        :disabled="row.picked_quantity == row.quantity"
                                                        :readonly="row.picked_quantity == row.quantity"
                                                        @change="onChangeQuantity(index)">
                                                    <span
                                                        class="block text-xs whitespace-normal invalid-feedback text-red"
                                                        v-if="form.errors.has('items.' + index + '.picked_quantity')"
                                                        v-html="form.errors.get('items.' + index + '.picked_quantity')">
                                                    </span>
                                                @else
                                                    <input
                                                        class="picked_quantity w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple"
                                                        data-item="picked_quantity" v-model="row.picked_quantity"
                                                        type="number" autocomplete="off" disabled readonly>
                                                @endif
                                            </div>
                                        </x-table.td>

                                        <x-table.td class="hidden w-3/12 sm:table-cell">
                                            <div class="flex flex-col">
                                                @if ($fulfillment->permissions->can_be_picked)
                                                    <input
                                                        class="issue_note w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple"
                                                        data-item="issue_note" required="required"
                                                        v-bind:disabled="(row.issue == false) || (row.issue == 'false')"
                                                        name="items[][issue_note]" v-model="row.issue_note"
                                                        type="text" autocomplete="off">
                                                    <span
                                                        class="block text-xs whitespace-normal invalid-feedback text-red"
                                                        v-if="form.errors.has('items.' + index + '.issue_note')"
                                                        v-html="form.errors.get('items.' + index + '.issue_note')">
                                                    </span>
                                                @else
                                                    <input
                                                        class="issue_note w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple"
                                                        data-item="issue_note" v-model="row.issue_note"
                                                        type="text" autocomplete="off" disabled readonly>
                                                @endif
                                            </div>
                                        </x-table.td>

                                        <x-table.td class="hidden w-1/12 sm:table-cell">
                                            <div class="flex justify-center">
                                                <input type="checkbox" class="m-auto" name="items[][picked]"
                                                    data-item="picked" v-model="row.picked"
                                                    @if (!$fulfillment->permissions->can_be_picked) readonly disabled @endif>
                                            </div>
                                        </x-table.td>

                                        <x-table.td class="hidden w-1/12 sm:table-cell">
                                            <div class="flex justify-center">
                                                <input type="checkbox" class="m-auto" name="items[][issue]"
                                                    data-item="issue" v-model="row.issue"
                                                    @if (!$fulfillment->permissions->can_be_picked) readonly disabled @endif>
                                            </div>
                                        </x-table.td>
                                    </x-table.tr>

                                </x-table.tbody>
                            </x-table>
                        </div>
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans_choice('warehouse::fulfillments.comment', 2) }}" />
                    </x-slot>

                    <x-slot name="body">
                        <div class="sm:col-span-6">
                            <x-table>
                                <x-table.thead>
                                    <x-table.tr class="flex items-center px-1">
                                        <x-table.th class="hidden w-8/12 sm:table-cell">
                                            {{ trans_choice('warehouse::fulfillments.comment', 1) }}
                                        </x-table.th>

                                        <x-table.th class="hidden w-4/12 text-center sm:table-cell">
                                            {{ trans('warehouse::fulfillments.columns.by') }}
                                        </x-table.th>
                                    </x-table.tr>
                                </x-table.thead>

                                <x-table.tbody>
                                    <x-table.tr
                                        class="relative flex items-center px-1 border-b hover:bg-gray-100 group"
                                        v-for="(comment_row, index) in form.comments" ::key="index">

                                        <x-table.td class="hidden w-8/12 sm:table-cell">
                                            <div class="flex flex-col">
                                                <input
                                                    class="comment w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple"
                                                    data-item="comment" required="required"
                                                    name="comments[][comment]" v-model="comment_row.comment"
                                                    type="text" autocomplete="off">
                                                <span class="block text-xs whitespace-normal invalid-feedback text-red"
                                                    v-if="form.errors.has('comments.' + index + '.comment')"
                                                    v-html="form.errors.get('comments.' + index + '.comment')">
                                                </span>
                                            </div>
                                        </x-table.td>
                                        <x-table.td class="hidden w-4/12 sm:table-cell">
                                            <div class="flex flex-col">
                                                <input type="hidden" data-item="commented_by"
                                                    name="comments[][commented_by]"
                                                    v-model="comment_row.commented_by">
                                                <span
                                                    class="commented_by w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple">
                                                    @{{ comment_row.commented_author }}
                                                </span>
                                                <span class="block text-xs whitespace-normal invalid-feedback text-red"
                                                    v-if="form.errors.has('comments.' + index + '.commented_by')"
                                                    v-html="form.errors.get('comments.' + index + '.commented_by')">
                                                </span>
                                            </div>
                                        </x-table.td>
                                    </x-table.tr>
                                    @if ($fulfillment->permissions->can_be_picked)
                                        <x-table.tr id="addItem">
                                            <x-table.td class="hidden w-full sm:table-cell">
                                                <button type="button" v-on:click="onAddComment()"
                                                    title="{{ trans('general.add') }}"
                                                    class="flex items-center justify-center w-full text-secondary">
                                                    <span
                                                        class="mr-1 text-base font-bold material-icons-outlined">add</span>
                                                    {{ trans('general.form.add', ['field' => trans_choice('warehouse::fulfillments.comment', 1)]) }}
                                                </button>
                                            </x-table.td>
                                        </x-table.tr>
                                    @endif

                                </x-table.tbody>
                            </x-table>
                        </div>
                    </x-slot>
                </x-form.section>
                @can('update-warehouse-fulfillment')
                    <x-form.section class="mb-8">
                        @if ($fulfillment->permissions->can_be_picked)
                            <x-slot name="foot">
                                <x-form.buttons cancel-route="warehouse.fulfillment.index" />
                            </x-slot>
                        @else
                            <x-link kind="secondary" href="{{ route('warehouse.fulfillment.index') }}">
                                {{ trans('general.cancel') }}
                            </x-link>
                        @endif
                    </x-form.section>
                @endcan
            </x-form>
        </x-index.container>

        <input type="hidden" name="fulfillment" id="fulfillment_data" value="{{ json_encode($fulfillment) }}">
        <input type="hidden" name="user_id" id="user_id" value="{{ user_id() }}">
        <input type="hidden" name="user_name" id="user_name" value="{{ user()->name }}">
    </x-slot>

    <x-script folder="warehouse" file="fulfillments" />
</x-layouts.admin>
