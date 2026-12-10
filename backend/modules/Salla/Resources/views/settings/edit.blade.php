<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('general.salla', 1) }}</x-slot>

    <x-slot name="content">
        <x-form.container class="lg:w-full">
            <div class="border-b-2 border-gray-200  pb-4">
                <span class="text-sm font-light text-black">
                    {{ trans('salla::general.authinfo')}}
                </span>
            </div>

            <x-form.section>
                <x-slot name="body">
                    <x-form id="setting" method="POST" route="salla.auth">
                        <x-button
                            class="px-3 py-1.5 mb-3 sm:mb-0 rounded-xl text-sm font-medium leading-6 bg-schemeSecondary-green hover:bg-schemeTertiary-green text-white"
                            id="button-auth" type="submit" name="auth">
                            {{ trans('salla::general.auth') }}
                        </x-button>
                    </x-form>

                    @if($sallaAccounting)
                        <x-form id="setting" method="POST" route="salla.settings.store.products">
                            <x-button
                                class="w-12 h-8 px-2 py-2.5 flex items-center justify-center text-center text-sm font-medium sm:flex-1 cursor-pointer focus:outline-none transition-all bg-schemeSecondary-green hover:bg-schemeTertiary-green text-white  border-transparent text-white"
                                id="button-products" type="submit" name="store_products">
                                {{ trans('salla::settings.store_products') }}
                            </x-button>
                        </x-form>

                        <x-form id="setting" method="POST" route="salla.settings.store.orders">
                            <x-button
                                class="w-12 h-8 px-2 py-2.5 flex items-center justify-center text-center text-sm font-medium sm:flex-1 cursor-pointer focus:outline-none transition-all bg-schemeSecondary-green hover:bg-schemeTertiary-green text-white  border-transparent text-white"
                                id="button-orders" type="submit" name="store_orders">
                                {{ trans('salla::settings.store_orders') }}
                            </x-button>
                        </x-form>
                    @endif

                </x-slot>
            </x-form.section>
        </x-form.container>
    </x-slot>

    <x-script folder="settings" file="salla" />
</x-layouts.admin>
