<x-layouts.admin>
    <x-slot name="title">{{ trans('general.title.edit', ['type' => trans_choice('pos::general.promotion', 1)]) }}
    </x-slot>


    <x-slot name="content">
        <x-form.container>
            <x-form id="promotion" method="PATCH" :route="['pos.promotions.update', $salePromotion]" :model="$salePromotion">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text name="type" label="{{ trans('pos::general.type') }}" :value="$salePromotion->type" />
                        <x-form.group.number name="discount_percentage" label="{{ trans('pos::general.discount') }} %"
                            :value="$salePromotion->discount_percentage" />

                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans_choice('general.items', 2) }}" />
                    </x-slot>

                    <x-slot name="body">
                        <div class="sm:col-span-6">
                            <x-form.group.select multiple name="items_ids" label="{{ trans_choice('general.items', 1) }}"
                                :options="$items" :selected="$currentPromotionItems" remote remote_action="{{ route('items.index') }}"
                                form-group-class="el-select-tags-pl-38" />

                        </div>
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans_choice('pos::general.promotion_period', 2) }}" />
                    </x-slot>

                    <x-slot name="body">

                        <x-form.group.date name="start_date" label="{{ trans('general.start_date') }}" :value="$salePromotion->start_date"
                            icon="calendar_today" show-date-format="j F Y" date-format="Y-m-d" autocomplete="off" />
                        <x-form.group.date name="end_date" label="{{ trans('general.end_date') }}" :value="$salePromotion->end_date"
                            icon="calendar_today" show-date-format="j F Y" date-format="Y-m-d" autocomplete="off" />
                        <x-form.group.time name="start_time" label="{{ trans('pos::general.start_time') }}"
                            :value="$salePromotion->start_time" icon="calendar_today" autocomplete="off" />
                        <x-form.group.time name="end_time" label="{{ trans('pos::general.end_time') }}"
                            :value="$salePromotion->end_time" icon="calendar_today" autocomplete="off" />

                        <div class="sm:col-span-6">
                            <x-form.group.select multiple name="days"
                                label="{{ trans_choice('pos::general.days', 1) }}" :options="$weekDays"
                                :selected="$currentPromotionDays" form-group-class="el-select-tags-pl-38" />

                        </div>

                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="foot">
                        <x-form.buttons cancel-route="pos.promotions.index" />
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

    <x-script file="pos/promotions" />
</x-layouts.admin>
