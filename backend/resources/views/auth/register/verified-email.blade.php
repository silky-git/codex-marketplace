<x-layouts.auth>
    <x-slot name="title">
        {{ trans('auth.verified_email') }}
    </x-slot>

    <x-slot name="content">
        <div class="h-screen w-screen flex justify-center p-5">
            <div class="space-y-3 my-auto">
                <h1 class="font-semibold text-5xl lg:text-7xl text-center capitalize">{{ trans('auth.verified_email') }}
                </h1>
                <p class="text-center md:text-xl"> {{ trans('auth.verified_email_desc') }}</p>
                <div class="flex justify-center">
                    <a href="{{ route('login') }}"
                        class="px-6 py-2 rounded bg-blue-400 hover:bg-blue-500 text-white shadow font-semibold capitalize">
                        {{ trans('auth.go_to_login') }}
                    </a>
                </div>
            </div>
        </div>
    </x-slot>

    <x-script folder="auth" file="common" />
</x-layouts.auth>
