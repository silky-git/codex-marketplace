<x-layouts.auth class="bg-pos">
    <x-slot name="title">
        {{ trans('auth.register_user') }}
    </x-slot>

    <x-slot name="content" class="bg-pos">
        <div class="bg-pos flex justify-center h-full relative pb-24">
            <div class="border-t h-2 w-full border-black-200 absolute top-24"></div>
            <div class="w-full lg:w-1/2 mt-28 px-4 lg:px-12 mx-2 ">
                @include('auth.register.steps.steps')

                <div class=" rounded bg-white border px-4 py-8 mb-4">
                    {{-- steps header --}}
                    <div v-if="step == 1" class="text-3xl text-center">
                        Validate Your store
                    </div>
                    <div v-if="step == 2" class="text-3xl text-center">
                        Store details
                    </div>
                    <div v-if="step == 3" class="text-3xl text-center">
                        Login information
                    </div>
                    {{-- @{{ error }} --}}
                    <div v-if="error.status" v-html="error.message" class="w-full bg-red-100 text-red-600 p-3 rounded-sm font-semibold text-xs">
                    </div>
                   {{-- start success message --}}
                    <div :class="(form.response.success) ?
                    'w-full bg-green-100 text-green-600 p-3 rounded-sm font-semibold text-xs' :
                    'hidden'"
                        v-if="form.response.success" v-html="form.response.message" v-cloak></div>
                   {{-- end success message --}}
                   {{-- start error message --}}
                    <div :class="(form.response.error) ? 'w-full bg-red-100 text-red-600 p-3 rounded-sm font-semibold text-xs' :
                    'hidden'"
                        v-if="form.response.error" v-html="form.response.message" v-cloak></div>
                   {{-- end error message --}}
                   {{-- start form --}}
                        <x-form id="auth" route="signup.store">
                        <div class=" space-y-4 my-3.5 w-full lg:w-2/3 mx-auto mt-10">


                            @include('auth.register.steps.step-one')
                            @include('auth.register.steps.step-two')
                            @include('auth.register.steps.step-three')

                            <div class="flex justify-center items-center w-full gap-6">
                                <span @click="steper(-1)" class="bg-schemePrimary-blue w-24 px-4 py-2 text-center text-white rounded cursor-pointer">Back</span>
                                <span v-if="step != 3" @click="steper(1)" class="bg-schemePrimary-blue w-24 px-4 py-2 text-center text-white rounded cursor-pointer">Next</span>
                                <x-button v-if="step == 3" type="submit" ::disabled="form.loading"
                                class="relative flex items-center justify-center {{ theme_btn_primary() }} w-24 px-4 py-2 text-base rounded  "
                                override="class">
                                    <x-button.loading>
                                        {{ trans('auth.register') }}
                                    </x-button.loading>
                            </x-button>
                            </div>

                        </div>
                    </x-form>
                    {{-- end form --}}
                   </div>
                    {{-- Footer --}}
                    @push('links')
                    <div class="text-center mb-10 absolute bottom-10  text-sm font-light">
                        <a href="{{ route('login') }}" class="bg-schemePrimary-blue text-white text-xs mr-2 px-2.5 py-0.5 rounded hover:bg-schemeTertiary-blue"> {{ trans('auth.have_account') }} </a>
                    </div>
                    @endpush
                    <x-layouts.auth.footer />
                    {{-- Footer  Ends --}}

                </div>










            <div class="flex justify-center  absolute top-2 left-3">
                <img src="{{ asset('public/img/auth/ss-logo.png') }}" class=" w-16" alt="company logo">
            </div>
            {{-- Language Switcher --}}
            @include('auth.partials.language-switcher')
            {{-- Language Switcher Ends --}}
        </div>
    </x-slot>

    <x-script folder="auth" file="common" />
</x-layouts.auth>
