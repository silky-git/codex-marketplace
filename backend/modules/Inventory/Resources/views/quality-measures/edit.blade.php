<x-layouts.admin>
    <x-slot
        name="title">{{ trans('general.title.new', ['type' => trans_choice('inventory::qualitymeasures.name', 1)]) }}
    </x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="quality-measures" route="inventory.quality-measures.store">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}" />
                    </x-slot>

                    <x-slot name="body">

                        <x-form.group.text name="code" label="{{ trans('inventory::qualitymeasures.code') }}" />

                        <x-form.group.radio name="result"
                                            label="{{ trans_choice('inventory::qualitymeasures.result', 1) }}" :options="[
                                '1' => trans_choice('inventory::qualitymeasures.passed', 1),
                                '0' => trans_choice('inventory::qualitymeasures.failed', 1),
                            ]"
                                            checked="1" />

                        <akaunting-select class="required sm:col-span-3"
                                          :form-classes="[{ 'has-error': form.errors.get('item_id') }]"
                                          :title="'{{ trans('inventory::general.items') }}'"
                                          :placeholder="'{{ trans_choice('general.form.select.field', ['field' => trans_choice('inventory::general.items',1)]) }}'"
                                          :name="item_id" :options="{{ $items }}"
                                          :value="'{{ old('item_id') }}'"
                                          @change="changeItem" @interface="item_id = $event" :form-error="form.errors.get('item_id')"
                                          :no-data-text="'{{ trans('general.no_data') }}'"
                                          :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">
                        </akaunting-select>

                        <akaunting-select class="sm:col-span-3"
                                          :form-classes="[{ 'has-error': form.errors.get('batch_id') }]"
                                          :title="'{{ trans('general.batches') }}'"
                                          :placeholder="'{{ trans('general.form.select.field', ['field' => trans('general.batches')]) }}'"
                                          :options="batches" :value="'{{ old('batch_id') }}'"
                                          :form-error="form.errors.get('batch_id')"
                                          :no-data-text="'{{ trans('general.no_data') }}'"
                                          @change="(value)=>(form.batch_id=value)"
                                          :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">
                        </akaunting-select>

                        <x-form.group.text-area name="note"
                                                label="{{ trans('inventory::qualitymeasures.note') }}" />

                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="foot">
                        <x-form.buttons cancel-route="inventory.quality-measures.index" />
                    </x-slot>
                </x-form.section>
            </x-form>
        </x-form.container>
    </x-slot>

    @push('scripts_start')
        <script type="text/javascript">
            var locale = {!! json_encode(app()->getLocale()) !!};
        </script>
    @endpush

    <x-script file="inventory/quality_measures" />
</x-layouts.admin>
