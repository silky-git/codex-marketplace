<x-layouts.auth>
    <x-slot name="title">
        {{ trans('auth.reset_password') }}
    </x-slot>

    <x-slot name="content">
        <div class="grid lg:grid-cols-2 h-screen relative">
            {{-- L.H.S --}}
            <div class="bg-blue-100 bg-center place-content-center hidden lg:flex bg-no-repeat flex justify-center min-h-96 relative"
                style="background-image: url({{ asset('public/img/auth/auth-bg.svg') }}); background-size: 70% auto;">
                <div class="flex mt-auto pb-8 lg:pb-24 justify-center">
                    <div class="w-4/6 ">
                        {{-- Slider here --}}
                        {{-- @include('components.layouts.auth.sliders.login') --}}
                    </div>
                </div>
            </div>
            {{-- L.H.S Ends --}}
            {{-- R.H.S --}}
            <div class="bg-white flex justify-center">
                <div class="w-4/6 lg:w-42 my-auto" style="max-width: 380px;">
                    {{-- Logo --}}
                    <div class="flex justify-center ">
                        <img src="{{ asset('public/img/auth/ss-logo.png') }}" class="w-19" alt="company logo">
                    </div>
                    <div class="">
                        <p class="text-base lg:text-lg font-bold text-center">
                            {{ trans('auth.form_description.forgot_your_pwd') }}</p>
                        <p class=" lg:text-base md:text-small sm:text-xs text-center">
                            {{ trans('auth.form_description.forgot_your_pwd_desc') }}</p>
                    </div>
                    {{-- Logo Ends --}}

                    <div :class="(form.response.success) ?
                    'w-full bg-green-100 text-green-600 p-3 rounded-sm font-semibold text-xs' :
                    'hidden'"
                        v-if="form.response.success" v-html="form.response.message" v-cloak></div>

                    <div :class="(form.response.error) ? 'w-full bg-red-100 text-red-600 p-3 rounded-sm font-semibold text-xs' :
                    'hidden'"
                        v-if="form.response.error" v-html="form.response.message" v-cloak></div>


                    <x-form id="auth" route="reset.store">
                        <div class="grid sm:grid-cols-6 items-center my-3.5 space-y-2">
                            <x-form.input.hidden name="token" value="{{ $token }}" />

                            <x-form.group.email name="email" placeholder="{{ trans('general.email') }}"
                                form-group-class="sm:col-span-6" input-group-class="input-group-alternative" />

                            <x-form.group.password name="password" placeholder="{{ trans('auth.password.pass') }}"
                                form-group-class="sm:col-span-6" input-group-class="input-group-alternative" />

                            <x-form.group.password name="password_confirmation"
                                placeholder="{{ trans('auth.password.pass_confirm') }}" form-group-class="sm:col-span-6"
                                input-group-class="input-group-alternative" />

                            <x-button type="submit" ::disabled="form.loading"
                                class="relative flex items-center justify-center {{ theme_btn_primary() }} text-white px-6 py-1.5 text-base rounded-lg sm:col-span-6 h-10"
                                override="class">
                                <x-button.loading>
                                    {{ trans('auth.reset') }}
                                </x-button.loading>
                            </x-button>
                        </div>
                    </x-form>


                    {{-- Footer --}}
                    @push('links')
                        <div class="text-center mb-10 absolute bottom-10 text-center text-sm font-light">
                            <a href="{{ route('login') }}"
                                class="bg-schemePrimary-blue text-white text-xs mr-2 px-2.5 py-0.5 rounded hover:bg-schemeTertiary-blue">
                                {{ trans('auth.have_account') }} </a>
                        </div>
                    @endpush
                    <x-layouts.auth.footer />
                    {{-- Footer  Ends --}}
                </div>
            </div>
            {{-- R.H.S Ends --}}

            {{-- Language Switcher --}}
            @include('auth.partials.language-switcher')
            {{-- Language Switcher Ends --}}
        </div>
    </x-slot>

    <x-script folder="auth" file="common" />
</x-layouts.auth>
