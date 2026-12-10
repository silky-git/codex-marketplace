<x-layouts.auth>
    <x-slot name="title">
        OTP Code
    </x-slot>

    <x-slot name="content">

        <div class="grid lg:grid-cols-2 h-screen relative">
            {{-- L.H.S --}}
            <div class="bg-blue-100 bg-center place-content-center hidden lg:flex bg-no-repeat flex justify-center min-h-96 relative"
                style="background-image: url({{ asset('public/img/auth/auth-bg.svg') }}); background-size: 70% auto; background-position: 50% 30%;">
                <div class="flex  mt-auto pb-8 lg:pb-24 justify-center">
                    <div class="w-4/6">
                        {{-- Slider here --}}
                        @include('components.layouts.auth.sliders.login')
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
                    {{-- Logo Ends --}}
                    <div :class="(form.response.success) ?
                    'w-full bg-green-100 text-green-600 p-3 rounded-sm font-semibold text-xs' :
                    'hidden'"
                        v-if="form.response.success" v-html="form.response.message" v-cloak></div>

                    <div :class="(form.response.error) ? 'w-full bg-red-100 text-red-600 p-3 rounded-sm font-semibold text-xs' :
                    'hidden'"
                        v-if="form.response.error" v-html="form.response.message" v-cloak></div>


                    <div class="flex justify-center ">
                        <span>
                            {{ trans('auth.sent_OTP_code') . ':' . substr(auth()->user()->email, 0, 5) . '******' . substr(auth()->user()->email, -2) }}

                        </span>


                    </div>
                    <x-form id="auth" route="2fa.post">
                        @if (Session()->get('message_success'))
                            <span class="invalid-feedback" role="alert">
                                <strong
                                    class="{{ theme_btn_primary() }}">{{ Session()->get('message_success') }}</strong>
                            </span>
                        @endif
                        <div class="grid sm:grid-cols-12 gap-x-8 space-y-4 my-3.5">

                            <x-form.group.number name="code" placeholder="{{ trans('general.code') }}"
                                form-group-class="sm:col-span-7" input-group-class="input-group-alternative" />
                        </div>
                        <div class="grid sm:grid-cols-12 gap-x-8 space-y-4 my-3.5">
                            @error('code')
                                <span class="invalid-feedback" role="alert">
                                    <strong style="color:red;">{{ $message }}</strong>
                                </span>
                            @enderror

                        </div>
                        <div class="grid sm:grid-cols-12 gap-x-8 space-y-4 my-3.5">
                            <div class="col-md-8 offset-md-4">
                                <a class="btn btn-link" href="{{ route('2fa.resend') }}">Resend Code?</a>
                            </div>
                        </div>
                        <div>
                            <x-button type="submit" ::disabled="form.loading"
                                class="relative flex items-center justify-center {{ theme_btn_primary() }} px-6 py-1.5 text-base rounded-lg sm:col-span-6 h-10"
                                override="class">
                                <x-button.loading>
                                    {{ trans('auth.submit') }}
                                </x-button.loading>
                            </x-button>
                        </div>
                    </x-form>
                    {{-- Footer --}}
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
    @push('scripts_end')
        <script>
            var flash_notification = {!! session()->has('flash_notification') ? json_encode(session()->get('flash_notification')) : 'false' !!};
            {{ session()->forget('flash_notification') }}
        </script>
    @endpush
</x-layouts.auth>
