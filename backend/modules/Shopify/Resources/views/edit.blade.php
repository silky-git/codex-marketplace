<x-layouts.admin>
    <x-slot name="title">{{ trans('shopify::general.name') }}</x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="shopify" method="POST" route="shopify.settings.update">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}" description="{{ trans('shopify::general.description') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text
                            name="url"
                            label="{{ trans('shopify::general.form.url') }}"
                            placeholder="{{ trans('shopify::general.form.url_placeholder') . '.com' }}"
                            :value="old('url', setting('shopify.url'))" />

                        <x-form.group.select
                            name="type"
                            label="{{ trans_choice('general.types', 1) }}"
                            :options="['public' => 'Access Token', 'private' => 'Api Key']"
                            :selected="old('method', setting('shopify.type'))"
                            change="onSelectType"
                            not-required />

                        <x-form.group.text
                            name="access_token"
                            label="{{ trans('shopify::general.form.access_token') }}"
                            v-show="type_access_token"
                            :value="old('access_token', setting('shopify.access_token'))" />

                        <x-form.group.text
                            name="api_key"
                            label="{{ trans('shopify::general.form.api_key') }}"
                            v-show="type_api_key"
                            :value="old('api_password', setting('shopify.api_password'))" />

                        <x-form.group.text
                            name="api_password"
                            label="{{ trans('shopify::general.form.api_password') }}"
                            v-show="type_api_key"
                            :value="old('api_password', setting('shopify.api_password'))" />

                        <x-form.group.text
                            name="shared_secret"
                            label="{{ trans('shopify::general.form.shared_secret') }}"
                            v-show="type_api_key"
                            :value="old('shared_secret', setting('shopify.shared_secret'))" />

                        <x-form.group.select
                            add-new
                            name="account_id"
                            label="{{ trans_choice('general.accounts', 1) }}"
                            :options="$accounts"
                            :selected="old('account_id', setting('shopify.account_id'))"
                            not-required />

                        <x-form.group.select
                            add-new
                            name="product_category_id"
                            label="{{ trans('shopify::general.form.product_category') }}"
                            :options="$product_categories"
                            :selected="old('product_category_id', setting('shopify.product_category_id'))" />

                        <x-form.group.select
                            add-new
                            name="invoice_category_id"
                            label="{{ trans('shopify::general.form.invoice_category') }}"
                            :options="$invoice_categories"
                            :selected="old('invoice_category_id', setting('shopify.invoice_category_id'))" />

                        <x-form.group.toggle name="sync" label="{{ trans('general.enabled') }}" :value="old('sync', setting('shopify.sync'))" not-required />
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="foot">
                        <div class="flex items-center justify-end sm:col-span-6">
                            <x-dropdown id="dropdown-shopify-actions">
                                <x-slot name="trigger" :disabled="!setting()->has('shopify.account_id')" class="px-4 py-1 hover:bg-gray-200 rounded-lg ltr:mr-2 rtl:ml-2" override="class">
                                    <span class="material-icons-outlined align-middle  text-secondary text-2xl">expand_more</span> 
                                    &nbsp;{{ trans('shopify::general.form.sync.title') }}
                                </x-slot>
                    
                                @stack('button_dropdown_start')
                    
                                @can('create-sales-customers')
                                    @stack('contacts_button_start')

                                    <x-dropdown.button @click="count('customers')">
                                        {{ trans('shopify::general.form.sync.customer') }}
                                    </x-dropdown.button>

                                    @stack('contacts_button_end')
                                @endcan

                                @can('create-common-items')
                                    @stack('categories_button_start')

                                    <x-dropdown.button @click="count('products')">
                                        {{ trans('shopify::general.form.sync.product') }}
                                    </x-dropdown.button>

                                    @stack('categories_button_start')
                                @endcan

                                @can('create-sales-invoices')
                                    @stack('orders_button_start')

                                    <x-dropdown.button @click="count('orders')">
                                        {{ trans('shopify::general.form.sync.order') }}
                                    </x-dropdown.button>

                                    @stack('orders_button_end')
                                @endcan

                                @stack('button_dropdown_end')
                            </x-dropdown>

                            <x-link href="{{ url()->previous() }}" class="px-6 py-1.5 hover:bg-gray-200 rounded-lg ltr:mr-2 rtl:ml-2" override="class">
                                {{ trans('general.cancel') }}
                            </x-link>

                            <x-button
                                type="submit"
                                class="relative flex items-center justify-center bg-green hover:bg-green-700 text-white px-6 py-1.5 text-base rounded-lg disabled:bg-green-100"
                                ::disabled="form.loading"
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

        <akaunting-modal
            :show="show">
            <template #card-header>
                <h4 class="text-base font-medium">
                    @{{ title }}
                </h4>

                <button v-show="show_close" type="button" class="text-lg" @click="show = show_close = false" aria-hidden="true">
                    <span class="rounded-md border-b-2 px-2 py-1 text-sm bg-gray-100">esc</span>
                </button>
            </template>
            
                <template #modal-body>
                    <div class="py-1 px-5 bg-body h-5/6 overflow-y-auto">
                        <el-progress :text-inside="true" :stroke-width="24" :percentage="progress.total" :status="progress.status"></el-progress>
                        <div class="mt-3.5" id="progress-text" v-html="progress.text"></div>
                    </div>
                </template>

                <template #card-footer>
                    <span></span>
                </template>
        </akaunting-modal>

    </x-slot>

    <x-script alias="shopify" file="shopify" />
</x-layouts.admin>
