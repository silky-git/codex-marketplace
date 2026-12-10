<x-layouts.admin>
    <x-slot name="title">{{ trans('payroll::general.name') }}</x-slot>

    <x-slot name="content">
        <div class="mt-5">
            <x-tabs active="advanced">
                <x-slot name="navs">
                    <x-tabs.nav
                        id="advanced"
                        name="{{ trans('payroll::settings.run_payroll_advanced') }}"
                        active
                        class="relative px-8 text-sm text-black text-center pb-2 cursor-pointer transition-all border-b swiper-slide"
                    />

                    <x-tabs.nav
                        id="pay_item"
                        name="{{ trans('payroll::settings.pay_item') }}"
                        class="relative px-8 text-sm text-black text-center pb-2 cursor-pointer transition-all border-b swiper-slide"
                    />
                </x-slot>

                <x-slot name="content">
                    <x-tabs.tab id="advanced">
                        <x-form.container>
                            <x-form id="setting" route="payroll.settings.update">
                                <div class="mt-5">
                                    <x-form.section>
                                        <x-slot name="body">
                                            <x-form.group.text name="run_payroll_prefix" label="{{ trans('settings.invoice.prefix') }}" :value="old('run_payroll_prefix', setting('payroll.run_payroll_prefix'))" />
                    
                                            <x-form.group.text name="run_payroll_digit" label="{{ trans('settings.invoice.digit') }}" :value="old('run_payroll_digit', setting('payroll.run_payroll_digit'))" />
                    
                                            <x-form.group.text name="run_payroll_next" label="{{ trans('settings.invoice.next') }}" :value="old('run_payroll_next', setting('payroll.run_payroll_next'))" />
                    
                                            <x-form.group.select name="account" label="{{ trans_choice('general.accounts', 1) }}" :options="$accounts" :selected="old('account', setting('payroll.account'))" form-group-class="sm:col-span-3" />
                                        
                                            <x-form.group.select name="category" label="{{ trans_choice('general.categories', 1) }}" :options="$categories" :selected="setting('payroll.category')" form-group-class="sm:col-span-3" />

                                            <x-form.group.select name="payment_method" label="{{ trans_choice('general.payment_methods', 1) }}" :options="$payment_methods" :selected="old('payment_method', setting('payroll.payment_method'))" form-group-class="sm:col-span-3" />
                                        </x-slot>
                                    </x-form.section>
                                </div>
                                
                                <x-form.section>
                                    <x-slot name="foot">
                                        <x-form.buttons :cancel="url()->previous()" />
                                    </x-slot>
                                </x-form.section>
                            </x-form>
                        </x-form.container>
                    </x-tabs.tab>

                    <x-tabs.tab id="pay_item">
                        @include('payroll::settings.pay-item-index')
                    </x-tabs.tab>
                </x-slot>
            </x-tabs>
        </div>
    </x-slot>

    @push('content_content_end')
        <component v-bind:is="add_pay_item_html"></component>
        <component v-bind:is="edit_pay_item_html"></component>
    @endpush

    <x-script alias="payroll" file="payroll-settings" />
</x-layouts.admin>


