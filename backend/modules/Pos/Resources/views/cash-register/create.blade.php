<x-layouts.admin>
    <x-slot name="title">
    </x-slot>

    <x-slot name="content">
        <div class=" w-full flex justify-center">
            <div class="p-5 my-48 m-auto w-96">
                <x-form id="open_cash_register" route="pos.cash-register.store">
                    <div class="flex justify-center ">
                        <img class="w-40 items-center" src="{{ asset('public/img/auth/ss-logo.png') }}" />
                    </div>
                    <h3 class="text-md font-medium leading-3 text-center my-4 capitalize pb-1">
                        {{ trans('pos::cash-register.title') }}</h3>
                    <div class="grid sm:grid-cols-6 gap-x-8 space-y-3 my-3.5 ">
                        {{-- Hidden --}}
                        <x-form.group.text type="hidden" name="user_id" value="{{ auth()->id() }}" placeholder="user_id"
                            form-group-class="sm:col-span-6"
                            input-group-class="input-group-alternative hidden" />
                        <x-form.group.text type="hidden" name="company_id" placeholder="company_id"
                            value="{{ company_id() }}" form-group-class="sm:col-span-6 hidden"
                            input-group-class="input-group-alternative" />
                        {{-- Hidden Ends --}}

                        <x-form.group.text name="amount" placeholder="{{ trans('pos::cash-register.fields.amount') }}"
                            form-group-class="sm:col-span-6" input-group-class="input-group-alternative" />
                        
                        <x-form.group.select
                            name="warehouse_id"
                            :options="$warehouses"
                            :placeholder="trans('pos::cash-register.fields.select_branch')"
                            required
                            form-group-class="sm:col-span-6"
                            class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white 
                            disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple sm:col-span-6"
                        />

                        {{-- Submit Button --}}
                        <x-button type="submit" ::disabled="form.loading"
                            class="w-full relative flex py-2 items-center justify-center bg-schemePrimary-blue font-medium hover:bg-schemeSecondary-green text-white px-6 py-1.5 text-base
                             rounded disabled:bg-green-100 mx-auto sm:col-span-6 capitalize"
                            override="class">
                            {{ trans('pos::cash-register.buttons.open_register') }}
                        </x-button>
                    </div>
                </x-form>
            </div>
        </div>
    </x-slot>
    <x-script folder="pos" file="cash-register" />
</x-layouts.admin>
