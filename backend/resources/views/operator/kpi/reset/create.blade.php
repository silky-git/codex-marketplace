<x-layouts.auth>
    <x-slot name="title">
        {{ trans('auth.reset_password') }}
    </x-slot>
    <x-slot name="content">
        <div class="bg-gray-50 grid h-screen place-items-center">
            <div class="flex flex-col w-3/12  items-center justify-center px-6 py-8 mx-auto md:h-screen lg:py-0">
                <img class="w-auto h-36" src="{{ asset('public/img/operator/old_town.png') }}" alt="logo">
                <div class="w-full bg-white rounded-lg shadow dark:border md:mt-0 sm:max-w-md xl:p-0 dark:bg-gray-800 dark:border-gray-700">
                    <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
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


                        <x-form id="auth" route="kpi.reset.store">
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
                                    class="relative flex items-center justify-center bg-cyan-500 text-white px-6 py-1.5 text-base rounded-lg sm:col-span-6 h-10"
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
                            <a href="{{ route('kpi.login.create') }}" class="bg-schemePrimary-blue text-white text-xs mr-2 px-2.5 py-0.5 rounded hover:bg-schemeTertiary-blue"> {{ trans('auth.have_account') }} </a>
                        </div>
                        @endpush
                        <x-layouts.auth.footer />
                    </div>
                </div>
                {{-- Footer --}}
                <x-layouts.auth.footer />
            </div>
        </div>
    </x-slot>
    <x-script folder="auth" file="common" />
</x-layouts.auth>



