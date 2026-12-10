<x-layouts.admin>
    <x-slot name="title">
        {{ trans('general.title.edit', ['type' => trans('double-entry::general.journal_entry')]) }}
    </x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form
                id="journal-entry"
                method="PATCH"
                :route="['double-entry.journal-entry.update', $journal->id]"
                :model="$journal">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head
                            title="{{ trans('general.general') }}"
                            description="{{ trans('double-entry::general.form_description.manual_journal.general') }}"
                        />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.date
                            name="paid_at"
                            :label="trans('general.date')"
                            :show-date-format="company_date_format()"
                            date-format="Y-m-d"
                        />

                        <x-form.group.text name="journal_number" :label="trans_choice('general.numbers', 1)" />

                        <x-form.group.text name="reference" :label="trans('general.reference')" not-required />

                        <x-form.group.select name="currency_code" :label="trans_choice('general.currencies', 1)" :options="$currencies" change="onChangeCurrency" />

                        <x-form.input.hidden name="currency_rate" :value="$journal->currency_rate" />

                        <x-form.group.select name="basis" :label="trans('general.basis')" :options="$basis" />

                        <x-form.group.textarea name="description" :label="trans('general.description')" />

                        <x-form.group.file
                            name="attachment"
                            :label="trans('general.attachment')"
                            form-group-class="sm:col-span-6"
                            :options="['acceptedFiles' => $file_types]"
                            singleWidthClasses="true"
                            multiple
                            not-required
                        />
                    </x-slot>
                </x-form.section>

                <x-form.section class="mb-0" override="class">
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans_choice('general.items', 2) }}" description="{{ trans('double-entry::general.form_description.manual_journal.items') }}" />
                    </x-slot>
                </x-form.section>

                <x-table>
                    <x-table.thead>
                        <x-table.tr class="flex items-center px-1">
                            <x-table.th class="w-3/12">{{ trans('double-entry::general.account') }}</x-table.th>
                            <x-table.th class="w-4/12">{{ trans_choice('general.notes', 1) }}</x-table.th>
                            <x-table.th class="w-2/12 flex justify-center items-center">{{ trans('double-entry::general.debit') }}</x-table.th>
                            <x-table.th class="w-2/12 flex justify-center items-center">{{ trans('double-entry::general.credit') }}</x-table.th>
                            <x-table.th class="w-1/12 flex justify-center items-center">{{ trans('general.actions') }}</x-table.th>
                        </x-table.tr>
                    </x-table.thead>
                    <x-table.tbody>
                        @include('double-entry::journal_entry.item')
                        <x-table.tr class="flex items-center px-1">
                            <x-table.td>
                                <x-button
                                    type="button"
                                    class="px-3 py-1.5 mb-3 sm:mt-2 sm:mb-0 rounded-md text-sm font-medium leading-6"
                                    override="class"
                                    :title="trans('general.add')"
                                    v-on:click="onAddItem">
                                    <span class="material-icons-outlined">add</span>
                                </x-button>
                            </x-table.td>
                        </x-table.tr>
                        <x-table.tr class="flex items-center px-1">
                            <x-table.td class="w-8/12 ltr:text-right rtl:text-left">{{ trans('invoices.sub_total') }}</x-table.td>
                            <x-table.td class="w-2/12 ltr:text-right rtl:text-left truncate">
                                <x-form.group.money
                                    name="sub_total_debit"
                                    value="0.00"
                                    v-model="sub_total.debit_formatted"
                                    form-group-class="hidden"
                                    :currency="$currency"
                                    disabled
                                    masked />
                                <span v-html="sub_total.debit_formatted" class="sar_symbol"></span>
                            </x-table.td>
                            <x-table.td class="w-2/12 ltr:text-right rtl:text-left truncate">
                                <x-form.group.money
                                    name="sub_total_credit"
                                    value="0.00"
                                    v-model="sub_total.credit_formatted"
                                    form-group-class="hidden"
                                    :currency="$currency"
                                    disabled
                                    masked />
                                <span v-html="sub_total.credit_formatted" class="sar_symbol"></span>
                            </x-table.td>
                        </x-table.tr>
                        <x-table.tr class="flex items-center px-1">
                            <x-table.td class="w-8/12 ltr:text-right rtl:text-left">{{ trans('invoices.total') }}</x-table.td>
                            <x-table.td class="w-2/12 ltr:text-right rtl:text-left truncate" v-bind:style="{ background: color.debit}">
                                <x-form.group.money
                                    name="grand_total_debit"
                                    value="0.00"
                                    v-model="grand_total.debit_formatted"
                                    form-group-class="hidden"
                                    :currency="$currency"
                                    disabled
                                    masked />
                                <span v-html="grand_total.debit_formatted" class="sar_symbol"></span>
                            </x-table.td>
                            <x-table.td class="w-2/12 ltr:text-right rtl:text-left truncate" v-bind:style="{ background: color.credit}">
                                <x-form.group.money
                                    name="grand_total_credit"
                                    value="0.00"
                                    v-model="grand_total.credit_formatted"
                                    form-group-class="hidden"
                                    :currency="$currency"
                                    disabled
                                    masked />
                                <span v-html="grand_total.credit_formatted" class="sar_symbol"></span>
                            </x-table.td>
                        </x-table.tr>
                    </x-table.tbody>
                </x-table>

                <x-form.section>
                    <x-slot name="foot">
                        <div class="sm:col-span-6 flex items-center justify-end">
                            <x-link
                                href="{{ route('double-entry.journal-entry.index') }}"
                                class="px-6 py-1.5 hover:bg-gray-200 rounded-lg ltr:mr-2 rtl:ml-2"
                                override="class">
                                {{ trans('general.cancel') }}
                            </x-link>

                            <x-button
                                type="submit"
                                class="relative flex items-center justify-center bg-green hover:bg-green-700 text-white px-6 py-1.5 text-base rounded-lg disabled:bg-green-100"
                                ::disabled="form.loading || journal_button"
                                override="class"
                            >
                                <i v-if="form.loading" class="animate-submit delay-[0.28s] absolute w-3 h-3 rounded-full left-0 right-0 -top-3.5 m-auto before:absolute before:w-2 before:h-2 before:rounded-full before:animate-submit before:delay-[0.14s] after:absolute after:w-2 after:h-2 after:rounded-full after:animate-submit before:-left-3.5 after:-left-3.5 after:delay-[0.42s]"></i>
                                <span :class="[{'opacity-0': form.loading}]">
                                    {{ trans('general.save') }}
                                </span>
                            </x-button>
                        </div>
                    </x-slot>
                </x-form.section>
            </x-form>
        </x-form.container>
    </x-slot>

    @push('scripts_start')
        <script type="text/javascript">
            var journal_items = {!! $journal_items !!};
        </script>

        <script src="{{ asset('modules/DoubleEntry/Resources/assets/js/journal-entries.min.js?v=' . module_version('double-entry')) }}"></script>
    @endpush
</x-layouts.admin>
