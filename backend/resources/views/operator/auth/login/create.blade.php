<x-layouts.auth>
    <x-slot name="title">
        {{ trans('auth.signin') }}
    </x-slot>
    <x-slot name="content">
        <div class="bg-gray-50 grid h-screen place-items-center">
            <div class="flex flex-col w-3/12  items-center justify-center px-6 py-8 mx-auto md:h-screen lg:py-0">
                {{-- <a href="#" class="flex items-center mb-2 text-2xl font-semibold text-gray-900 dark:text-white"> --}}
                    <img class="w-auto h-36" src="{{ asset('public/img/operator/old_town.png') }}" alt="logo">
                {{-- </a> --}}
                <div class="w-full bg-white rounded-lg shadow dark:border md:mt-0 sm:max-w-md xl:p-0 dark:bg-gray-800 dark:border-gray-700">
                    <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                        <h1 class="text-center text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl dark:text-white">
                            {{ trans('auth.signin') }}
                        </h1>
                        <x-form id="auth" class="space-y-4 md:space-y-6" route="login.store">
                            {{-- Notifications --}}
                            <div :class="(form.response.success) ? 'w-full bg-green-100 text-green-600 p-3 rounded-sm font-semibold text-xs' :'hidden'" v-if="form.response.success" v-html="form.response.message" v-cloak></div>
                            <div :class="(form.response.error) ? 'w-full bg-red-100 text-red-600 p-3 rounded-sm font-semibold text-xs' :'hidden'" v-if="form.response.error" v-html="form.response.message" v-cloak></div>
                            <input type="hidden" name="locale" v-model="form.locale" value="{{ app()->getLocale() }}">
                            <div>
                                <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">{{ trans('general.email') }}</label>
                                <x-form.group.email type="email" name="email" id="email" form-group-class="sm:col-span-6" input-group-class="input-group-alternative"
                                class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="example@email.com" />
                            </div>
                            <div>
                                <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">{{ trans('auth.password.pass') }}</label>
                                <x-form.group.password type="password" name="password" id="password" form-group-class="sm:col-span-6" input-group-class="input-group-alternative" placeholder="••••••••"
                                class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" />
                            </div>

                            <div>
                                <div class="sm:col-span-6 flex flex-row justify-between items-center">
                                    @stack('remember_input_start')
                                    <div class="text-sm">
                                        <x-form.input.checkbox name="remember" label="{{ trans('auth.remember_me') }}"
                                            value="1" v-model="form.remember" id="checkbox-remember"
                                            class="text-purple focus:outline-none focus:sky-400 focus:border-primary" />
                                    </div>
                                    @stack('remember_input_end')

                                    @stack('forgotten-password-start')
                                    <a href="{{ route('forgot') }}" class="text-black-400 hover:text-black-700 text-sm">
                                        {{ trans('auth.forgot_password') }}
                                    </a>
                                    @stack('forgotten-password-end')
                                </div>
                            </div>
                            <x-button type="submit" ::disabled="form.loading"
                                class="w-full text-white bg-cyan-500 hover:bg-primary-700 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800"
                                override="class">
                                    <x-button.loading>
                                        {{ trans('auth.login') }}
                                    </x-button.loading>
                            </x-button>
                            {{-- input hidden to be used for session  --}}
                            <input type="hidden" name="operator" v-model="form.session" value="hewar">
                            <p class="text-center text-sm font-light text-gray-500 dark:text-gray-400">
                                {{-- TODO: Change the route to operater prefix auth signup --}}
                                {{-- <a href="{{ route('operator.signup') }}" class="text-center text-sm font-light text-gray-500 dark:text-gray-400"> {{ trans('auth.no_account') }} </a> --}}
                            </p>
                        </x-form>
                    </div>
                </div>
                {{-- Footer --}}
                <x-layouts.auth.footer />
            </div>
            {{-- Language Switcher --}}
            {{-- @include('auth.partials.language-switcher') --}}
            {{-- Language Switcher Ends --}}
        </div>
    </x-slot>
    <x-script folder="auth" file="common" />
</x-layouts.auth>
