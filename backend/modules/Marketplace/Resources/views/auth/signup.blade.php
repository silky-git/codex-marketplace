<x-layouts.auth>
    <x-slot name="title">
        {{ trans('auth.register_user') }}
    </x-slot>

    <x-slot name="content">
        <div class="relative grid h-screen lg:grid-cols-2">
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
            <div class="flex justify-center bg-white">
                <div class="w-3/6 my-auto">
                    {{-- Logo --}}
                    <div class="flex justify-center ">
                        <img src="{{ asset('public/img/auth/ss-logo.png') }}" class="w-36" alt="company logo">
                    </div>
                    {{-- Logo Ends --}}

                    <div :class="(form.response.success) ?
                    'w-full bg-green-100 text-green-600 p-3 rounded-sm font-semibold text-xs' :
                    'hidden'"
                        v-if="form.response.success" v-html="form.response.message" v-cloak></div>

                    <div :class="(form.response.error) ? 'w-full bg-red-100 text-red-600 p-3 rounded-sm font-semibold text-xs' :
                    'hidden'"
                        v-if="form.response.error" v-html="form.response.message" v-cloak></div>

                    <x-form id="auth" route="marketplace.signup.store">
                        <div class="grid sm:grid-cols-6 gap-x-2 space-y-4 my-3.5">

                            <input type="hidden" name="locale" v-model="form.locale" value="{{ app()->getLocale() }}">

                            <x-form.group.email name="email" placeholder="{{ trans('general.email') }}"
                                form-group-class="sm:col-span-6" input-group-class="input-group-alternative" />

                            @include('auth.register.phone_input')
                            <akaunting-select class="relative sm:col-span-3 required"
                                :form-classes="[{ 'has-error': form.errors.get('country_id') }]"
                                :title="'{{ trans_choice('general.countries', 1) }}'" :name="'country_id'"
                                :options="{{ $countries }}"
                                :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('general.countries', 1)]) }}'"
                                @interface="form.country_id = $event" @change="onChangeCountry()"
                                :form-error="form.errors.get('country_id')"
                                :no-data-text="'{{ trans('general.no_data') }}'"
                                :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">
                            </akaunting-select>
                            <akaunting-select class="relative sm:col-span-3 required"
                                :form-classes="[{ 'has-error': form.errors.get('city_id') }]" :options="cities"
                                :disabled="cities.length < 1" :title="'{{ trans_choice('general.cities', 1) }}'"
                                :name="'city_id'"
                                :placeholder="'{{ trans('general.form.select.field', ['field' => trans_choice('general.cities', 1)]) }}'"
                                @interface="form.city_id = $event" v-model="form.city_id"
                                :form-error="form.errors.get('city_id')"
                                :no-data-text="'{{ trans('general.no_data') }}'"
                                :no-matching-data-text="'{{ trans('general.no_matching_data') }}'">
                            </akaunting-select>
                            <x-form.group.password name="password" placeholder="{{ trans('auth.password.pass') }}"
                                form-group-class="sm:col-span-6" input-group-class="input-group-alternative" />

                            <x-form.group.password name="password_confirmation"
                                placeholder="{{ trans('auth.password.pass_confirm') }}"
                                form-group-class="sm:col-span-6" input-group-class="input-group-alternative" />


                            <x-button type="submit" ::disabled="form.loading"
                                class="relative flex items-center justify-center {{ theme_btn_primary() }} px-6 py-1.5 text-base rounded-lg sm:col-span-6 h-10"
                                override="class">
                                    <x-button.loading>
                                        {{ trans('auth.register') }}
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
</x-layouts.auth>
