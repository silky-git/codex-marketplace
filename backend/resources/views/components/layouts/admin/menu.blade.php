@props(['companies'])

<!-- Header -->
<header class="z-50 w-full bg-indeal-primary sticky top-0 h-[88px]">
    <div class="flex items-center justify-between sticky w-full h-[88px]">

        <div class="xl:hidden flex items-center">
            <span class="material-icons text-white js-hamburger-menu">menu</span>

            @can('create-banking-transactions')
                <x-dropdown id="dropdown-mobile-actions">
                    <x-slot name="trigger">
                        <span class="material-icons">more_horiz</span>
                    </x-slot>

                    <x-dropdown.link href="{{ route('transactions.create', ['type' => 'income']) }}">
                        {{ trans('general.title.new', ['type' => trans_choice('general.incomes', 1)]) }}
                    </x-dropdown.link>

                    <x-dropdown.link href="{{ route('transactions.create', ['type' => 'expense']) }}" kind="custom"
                        class="{{ theme_btn_primary() }}">
                        {{ trans('general.title.new', ['type' => trans_choice('general.expenses', 1)]) }}
                    </x-dropdown.link>
                </x-dropdown>
            @endcan
        </div>

        <!-- silky icon with name -->
        <div class="w-full md:w-6/12">
            <div class="flex flex-col md:flex-row items-center pl-0" style="padding-inline-start: 51.14px;">
                <!-- Logo Icon -->
                <div class="hidden md:block flex items-center justify-center mx-2 mb-2 md:mb-0">
                    <img src="public/images/silky-icon.png" alt="Logo Icon"style="
    width: 140px;
" />
                </div>

                <!-- Logo Text -->
                {{-- <div class="hidden md:block items-center justify-center mx-2 mb-2 md:mb-0">
            <img src="public/images/silky-text.png" alt="Logo Icon" />
        </div> --}}

                <div class="md:block font-semibold header-greeting-text"
                    style="font-size: 24px; padding-inline-start: 51.14px;">
                    <h1 class="text-white m-0 font-semibold">
                        Hello, {{ auth()->user()->name }}
                    </h1>
                </div>
            </div>
        </div>

        <!-- Right side items -->
        <div class="flex items-center group space-x-4 rtl:space-x-reverse menu-toggle-buttons">

            <!-- Right side items -->

            <x-tooltip id="tooltip-language" placement="bottom" message="{{ __('Change Language') }}">
                <button type="button"
                    class="language-item menu-button flex items-center p-2 justify-center cursor-pointer js-menu-toggles"
                    data-menu="language-menu">
                    <span id="menu-language-icon" name="language"
                        class="overflow-hidden  text-white material-icons-outlined"
                        style="font-size:24px;">language</span>
                </button>
            </x-tooltip>

            @php
                $notification_count = $notification_count ?? 0;
                $hasNotificationsPermission = auth()->check() && auth()->user()->can('read-notifications');
            @endphp

            @if ($hasNotificationsPermission)
                <x-tooltip id="tooltip-notifications" placement="bottom"
                    message="{{ trans_choice('general.notifications', 2) ?? 'Notifications' }}">
                    <button type="button" @class([
                        'flex items-center menu-button p-2 justify-center relative cursor-pointer js-menu-toggles',
                        'animate-vibrate' => $notification_count > 0,
                    ]) data-menu="notifications-menu">
                        <span id="menu-notification-icon" name="notifications"
                            class="overflow-hidden text-white material-icons-outlined"
                            style="font-size: 24px;">notifications</span>
                    </button>

                    @if ($notification_count > 0)
                        <span data-notification-count
                            class="w-2 h-2 absolute top-3 right-4 inline-flex items-center justify-center p-2.5 text-xs text-white font-bold leading-none transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">
                            {{ $notification_count }}
                        </span>
                    @endif
                </x-tooltip>
            @endif

            @if (function_exists('isVendor') && isVendor() && route('marketplace.chats'))
                <x-tooltip id="tooltip-chats" placement="bottom"
                    message="{{ trans_choice('general.Chats', 2) ?? 'Chats' }}">
                    <a href="{{ route('marketplace.chats') }}" @class([
                        'flex items-center menu-button justify-center p-2 relative cursor-pointer js-menu-toggles',
                        'animate-vibrate' => false,
                    ])>
                        <span id="menu-chat-notification-icon" name="chat"
                            class="overflow-hidden text-white material-icons-outlined"
                            style="font-size: 24px;">chat</span>
                    </a>

                    @if (isset($notification_count) && $notification_count > 0)
                        <span data-notification-count
                            class="w-2 h-2 absolute top-0 right-2 inline-flex items-center justify-center p-2.5 text-xs text-white font-bold leading-none transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">
                            {{ $notification_count }}
                        </span>
                    @endif
                </x-tooltip>
            @endif

            <x-tooltip id="tooltip-new" placement="bottom" message="{{ trans('general.new') ?? 'New' }}">
                <button type="button"
                    class="add-item menu-button  p-2 flex items-center justify-center cursor-pointer js-menu-toggles"
                    data-menu="add-new-menu">
                    <span id="menu-neww-icon" name="add_circle_outline"
                        class="overflow-hidden  text-white material-icons-outlined"
                        style="font-size: 24px;">add_circle_outline</span>
                </button>
            </x-tooltip>

            <x-tooltip id="tooltip-settings" placement="bottom"
                message="{{ trans_choice('general.settings', 2) ?? 'Settings' }}">
                <button type="button"
                    class="settings-item menu-button p-2 flex items-center justify-center cursor-pointer js-menu-toggles"
                    data-menu="settings-menu">
                    <span id="menu-settings-icon" name="settings"
                        class="overflow-hidden text-white material-icons-outlined"
                        style="font-size: 24px;">settings</span>
                </button>
            </x-tooltip>

            <div class="flex items-center" style="padding-inline-end: 32px;">
                <!-- Profile -->
                <x-tooltip id="tooltip-profile" placement="bottom" message="{{ __('Profile') }}">
                    <div class="flex items-center justify-center cursor-pointer menu-button p-2 js-menu-toggles"
                        data-menu="profile-menu">
                        <span name="account_circle"
                            class="profile-icon flex items-center justify-center text-white material-icons-outlined"
                            id="profile-menu-icon" style="font-size: 24px;">
                            account_circle
                        </span>
                    </div>
                </x-tooltip>


                <div id="tooltip-profile"
                    class="absolute z-20 invisible inline-block w-auto px-2 py-1 text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-lg shadow-sm opacity-0 whitespace-nowrap tooltip-content">
                    {{ trans('auth.profile') ?? 'Profile' }}
                    <div class="absolute w-2 h-2 border-gray-200 before:absolute before:w-2 before:h-2 before:bg-white before:border-gray-200 before:transform before:rotate-45 before:border -top-1 before:border-t-0 before:border-r-0 left-1/2 transform -translate-x-1/2"
                        data-popper-arrow></div>
                </div>

            </div>
        </div>
    </div>
</header>


@stack('menu_start')

<div data-real-menu
    class="h-full flex fixed  js-menu z-20 xl:z-10 transition-all ltr:-left-80 rtl:-right-80 xl:ltr:left-0 xl:rtl:right-0  ">

    <!-- Navbar -->

    <nav class="menu-list js-main-menu !text-schemePrimary-black " id="sidenav-main">
        <div class="relative cursor-pointer">


            @can('read-common-companies')
                <div id="dropdown-menu-company" class="absolute right-0 mt-3 pt-2 bg-white rounded-md shadow-xl z-20 hidden"
                    style="left: auto; min-width: 10rem;">
                    @foreach ($companies as $com)
                        <a href="{{ route('companies.switch', $com->id) }}" id="$com->id"
                            class="h-9 leading-9 flex items-center text-sm px-2" role="menuitem" tabindex="-1">
                            <div class="w-full h-full flex items-center rounded-md px-2 hover:bg-lilac-100">
                                <span class="material-icons-outlined overflow-hidden text-purple text-xl">business</span>
                                <span
                                    class="ltr:pl-2 rtl:pr-2 text-purple text-xs truncate">{{ Str::limit($com->name, 18) }}</span>
                            </div>
                        </a>
                    @endforeach

                    @can('update-common-companies')
                        <a href="{{ route('companies.index') }}"
                            class="h-9 leading-9 flex items-center text-sm px-2 mt-2 border-t rounded-bl rounded-br group hover:bg-purple">
                            <div class="w-full h-full flex items-center rounded-md px-2">
                                <span
                                    class="material-icons-outlined overflow-hidden text-purple text-xl group-hover:text-white">settings</span>
                                <span class="ltr:pl-2 rtl:pr-2 text-purple text-xs truncate group-hover:text-white">
                                    {{ trans('general.title.manage', ['type' => trans_choice('general.companies', 2)]) }}
                                </span>
                            </div>
                        </a>
                    @endcan
                </div>
            @endcan
        </div>

        <div class="main-menu transform">
            {!! menu('admin') !!}
        </div>
    </nav>


    @php
        $allowedLanguages = language()->allowed();
    @endphp


    <div class="language-menu user-menu menu-list fixed h-full ltr:-right-80 rtl:-left-80 ">
        <div class="flex w-full justify-end">
            <span data-menu-close
                class="material-icons ltr:text-right rtl:text-left transition-all text-lg text-indeal-purple cursor-pointer">cancel</span>
        </div>

        <div class="flex items-center mb-3 px-4 py-2">
            <span name="language"
                class="material-icons-outlined w-8 h-8 flex items-center justify-center text-purple text-2xl">language</span>
            <div class="text-black ltr:ml-2 rtl:mr-2 text-lg font-medium">{{ __('Change Language') }}</div>
        </div>

        <div class="px-2 pb-4">
            @foreach ($allowedLanguages as $locale => $language)
                <button type="button"
                    class="w-full flex items-center px-4 py-3 text-sm rounded-2xl menu-item text-left transition-colors duration-200"
                    onclick="changeLanguage('{{ $locale }}')">
                    <img src="https://flagcdn.com/16x12/{{ strtolower(explode('-', $locale)[1] ?? 'us') }}.png"
                        class="w-5 h-4 rounded-sm ml-2 mr-3 rtl:ml-3 rtl:mr-2 rtl:order-first"
                        alt="{{ $language }}">
                    <span class="flex-1 rtl:text-right">{{ $language }}</span>
                    @if ($locale === app()->getLocale())
                        <span
                            class="material-icons-outlined text-green-500 ml-2 mr-2 rtl:mr-2 rtl:ml-2 rtl:order-last">check</span>
                    @endif
                </button>
            @endforeach
        </div>
    </div>


    <!-- 4 Header settings -->
    <div class="profile-menu user-menu menu-list fixed h-full ltr:-right-80 rtl:-left-80   ">
        <div class="flex w-full justify-end">
            <span data-menu-close id="menu-cancel"
                class="material-icons  ltr:text-right rtl:text-left  transition-all  text-lg text-indeal-purple cursor-pointer">cancel</span>
        </div>
        <div class="flex h-12.5">
            @if (setting('default.use_gravatar', '0') == '1')
                <img src="{{ user()->picture }}" alt="{{ user()->name }}" class="w-8 h-8 rounded-full"
                    alt="{{ user()->name }}" title="{{ user()->name }}">
            @elseif (is_object(user()->picture))
                <img src="{{ Storage::url(user()->picture->id) }}" class="w-8 h-8 rounded-full"
                    alt="{{ user()->name }}" title="{{ user()->name }}">
            @else
                <span name="account_circle"
                    class="material-icons-outlined w-8 h-8 flex items-center justify-center text-purple text-2xl"
                    alt="{{ user()->name }}" title="{{ user()->name }}">account_circle</span>
            @endif

            @stack('navbar_profile_welcome')

            <div class="flex flex-col text-black ml-2">
                <span class="text-xs">{{ trans('general.welcome') }}</span>

                {{ user()->name }}
            </div>
        </div>

        <livewire:menu.profile />
    </div>


    <div class="notifications-menu user-menu menu-list fixed h-full ltr:-right-80 rtl:-left-80  ">
        <div class="flex w-full justify-end">
            <span data-menu-close id="menu-cancel"
                class="material-icons  ltr:text-right rtl:text-left  transition-all  text-lg text-indeal-purple cursor-pointer">cancel</span>
        </div>
        <div class="flex items-center mb-3">
            <span name="notifications"
                class="material-icons-outlined w-8 h-8 flex items-center justify-center text-purple text-2xl">notifications</span>

            <div class="text-black ltr:ml-1 rtl:mr-1">
                {{ trans_choice('general.your_notifications', 2) }}
            </div>
        </div>

        <livewire:menu.notifications />
    </div>


    <div class="settings-menu user-menu menu-list fixed h-full overflow-y-unset ltr:-right-80 rtl:-left-80  ">
        <div class="flex w-full justify-end">
            <span data-menu-close id="menu-cancel"
                class="material-icons  ltr:text-right rtl:text-left  transition-all  text-lg text-indeal-purple cursor-pointer">cancel</span>
        </div>

        <div class="flex items-center mb-3">
            <span name="settings"
                class="material-icons-outlined w-8 h-8 flex items-center justify-center text-purple text-2xl">settings</span>

            <div class="text-black ltr:ml-1 rtl:mr-1">
                {{ trans_choice('general.settings', 2) }}
            </div>
        </div>

        <livewire:menu.settings />
    </div>

    <div class="add-new-menu user-menu menu-list fixed h-full ltr:-right-80 rtl:-left-80 ">
        <div class="flex w-full justify-end">
            <span data-menu-close id="menu-cancel"
                class="material-icons  ltr:text-right rtl:text-left  transition-all  text-lg text-indeal-purple cursor-pointer">cancel</span>
        </div>

        <div class="flex items-center mb-3">
            <span name="add_circle_outline"
                class="material-icons-outlined w-8 h-8 flex items-center justify-center text-schemeSecondary-green text-2xl">add_circle_outline</span>

            <div class="text-black ltr:ml-1 rtl:mr-1">
                {{ trans('general.new_more') }}
            </div>
        </div>

        <livewire:menu.neww />
    </div>

    <!-- 4 Header settings end -->
    <button type="button"
        class="toggle-button absolute ltr:-right-4 rtl:-left-4  cursor-pointer transition-opacity ease-in-out z-50 mt-4">
        <span
            class="material-icons text-4xl text-indeal-purple transform ltr:rotate-90 rtl:-rotate-90">expand_circle_down</span>
    </button>

    <div class="fixed w-full h-full invisible lg:hidden js-menu-background"
        style="background-color: rgba(0, 0, 0, 0.5); z-index: -1;"></div>
</div>


<x-loading.menu />



@stack('menu_end')
