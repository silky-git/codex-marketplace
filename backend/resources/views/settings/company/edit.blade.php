<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('general.companies', 1) }}</x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="setting" method="PATCH" route="settings.company.update">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}"
                            description="{{ trans('settings.company.form_description.general') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <div class="sm:col-span-3 grid gap-x-8 gap-y-6 grid-rows-4">
                            <x-form.group.text name="name" label="{{ trans('settings.company.name') }}"
                                value="{{ setting('company.name') }}" />

                            <x-form.group.text name="email" label="{{ trans('settings.company.email') }}"
                                value="{{ setting('company.email') }}" />

                            <x-form.group.text name="phone" label="{{ trans('settings.company.phone') }}"
                                value="{{ setting('company.phone') }}" not-required />

                            <x-form.group.text name="tax_number" label="{{ trans('general.tax_number') }}"
                                value="{{ setting('company.tax_number') }}" not-required />

                            <x-form.group.text name="cr_number" label="{{ trans('general.cr_number') }}"
                                value="{{ setting('company.cr_number') }}" not-required />
                        </div>

                        <div class="sm:col-span-3">
                            <x-form.group.file name="logo" label="{{ trans('settings.company.logo') }}"
                                :value="setting('company.logo')" not-required />
                        </div>
                    </x-slot>
                </x-form.section>


                @if (isVendor())
                    <x-form.section>
                        <x-slot name="head">
                            <x-form.section.head
                                title="{{ trans('settings.company.market_place.minimum_order_amount') }}"
                                description="{{ trans('settings.company.market_place.minimum_order_amount_dis') }}" />
                        </x-slot>

                        <x-slot name="body">
                            <div class="sm:col-span-3 grid gap-x-8 gap-y-6 grid-rows-1">
                                <x-form.group.number name="minimum_order_amount"
                                    label="{{ trans('settings.company.minimum_order_amount') }}"
                                    value="{{ setting('company.minimum_order_amount') }}" />
                            </div>
                        </x-slot>
                    </x-form.section>

                    <x-form.section>
                        <x-slot name="head">
                            <x-form.section.head title="{{ trans('settings.company.shipping_fees') }}"
                                description="{{ trans('settings.company.shipping_fees_dis') }}" />
                        </x-slot>

                        <x-slot name="body">
                            <div class="sm:col-span-3 grid gap-x-8 gap-y-6 grid-rows-1">
                                <x-form.group.number name="shipping_fees"
                                    label="{{ trans('settings.company.shipping_fees') }}"
                                    value="{{ setting('company.shipping_fees') }}"
                                    label="{{ trans('settings.company.shipping_fees') }}"
                                    value="{{ setting('company.shipping_fees') }}" />
                            </div>
                        </x-slot>
                    </x-form.section>
                @endif

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.address') }}"
                            description="{{ trans('settings.company.form_description.address') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.textarea name="address" label="{{ trans('settings.company.address') }}"
                            :value="setting('company.address')" not-required />

                        <x-form.group.text name="city" label="{{ trans_choice('general.cities', 1) }}"
                            value="{{ setting('company.city') }}" not-required />

                        <x-form.group.text name="zip_code" label="{{ trans('general.zip_code') }}"
                            value="{{ setting('company.zip_code') }}" not-required />

                        <x-form.group.text name="state" label="{{ trans('general.state') }}"
                            value="{{ setting('company.state') }}" not-required />


                        {{-- TODO: Create Component for this --}}
                        {{-- @php
                        $company_categories =
                            [
                                trans("general.company_categories.Accessories"),
                                trans("general.company_categories.Cosmetics"),
                                trans("general.company_categories.Handmade_Craft"),
                                trans("general.company_categories.Photography"),
                                trans("general.company_categories.Non_Profit"),
                                trans("general.company_categories.Gold_Jewelery"),
                                trans("general.company_categories.Abaya_Clothing"),
                                trans("general.company_categories.Chocolate"),
                                trans("general.company_categories.Gift_Shop"),
                                trans("general.company_categories.Perfume"),
                                trans("general.company_categories.Clothing"),
                                trans("general.company_categories.Fashion"),
                                trans("general.company_categories.Supermarket"),
                                trans("general.company_categories.Farmers_Honey"),
                                trans("general.company_categories.Fruit_Market"),
                                trans("general.company_categories.Soap"),
                                trans("general.company_categories.Calighraphy"),
                                trans("general.company_categories.Tea_Shop"),
                                trans("general.company_categories.Jewelery"),
                                trans("general.company_categories.Dates_and_honey"),
                                trans("general.company_categories.Kids_Clothing"),
                                trans("general.company_categories.Shoes_Clothing"),
                                trans("general.company_categories.Resturant"),
                                trans("general.company_categories.coffee"),
                                trans("general.company_categories.Other"),
                            ]
                        @endphp --}}

                        <x-form.group.select name="main_company_category" label="{!! trans('general.top_company_category') !!}"
                            :options="$main_company_category" :selected="setting('company.main_company_category')" required="true" model="form.main_company_category" />

                        <x-form.group.select name="company_category" label="{!! trans('general.company_category') !!}" :options="$company_categories"
                            :selected="setting('company.company_category')" required="true" model="form.company_category" />

                        <x-form.group.country />

                    </x-slot>
                </x-form.section>

                @can('update-settings-company')
                    <x-form.section>
                        <x-slot name="foot">
                            <x-form.buttons :cancel="url()->previous()" />
                        </x-slot>
                    </x-form.section>
                @endcan

                <x-form.input.hidden name="_prefix" value="company" />
            </x-form>
        </x-form.container>
    </x-slot>

    <x-script folder="settings" file="settings" />
</x-layouts.admin>
