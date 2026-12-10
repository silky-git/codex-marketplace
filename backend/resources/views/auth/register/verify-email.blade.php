<x-layouts.auth>
    <x-slot name="title">
        {{ trans('auth.verify_email') }}
    </x-slot>

    <x-slot name="content">
        <div class="flex justify-center w-screen h-screen p-5">
            <div class="my-auto space-y-3">
                <h1 class="text-5xl font-semibold text-center capitalize lg:text-7xl">{{ trans('auth.verify_email') }}
                </h1>
                <p class="text-center md:text-xl"> {{ trans('auth.verify_email_desc') }}</p>
                <div class="flex justify-center h-96">
                    <img class="" src="{{ asset('/public/img/auth/verify_mail.png') }}" />
                </div>
                <div class="flex justify-center">
                    <a href="{{ route('login') }}"
                        class="px-6 py-2 font-semibold text-white capitalize rounded shadow bg-schemePrimary-blue hover:bg-schemeTertiary-blue">
                        {{ trans('auth.go_to_login') }}
                    </a>
                </div>
            </div>
        </div>
    </x-slot>

    <x-script folder="auth" file="common" />
</x-layouts.auth>
