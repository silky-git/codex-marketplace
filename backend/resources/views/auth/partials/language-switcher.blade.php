@php

$allowedLanguages = language()->allowed();
$selectedLanguage = $allowedLanguages[app()->getLocale()] ?? null;

/**
 * Returns key to load flag icon
 * @param String $key - Language Key
 * @return string - Key
 */
function getFlagKey(string $key)
{
    $keyArray = explode('-', $key);
    return $keyArray[1] ?? "GB";
}

/**
 * Returns Current language full name
 * @param String $key - Language Key
 * @return string - Language full name
 */
function getLangName(string $key)
{
    return $key;
}

@endphp
<div class="absolute top-2 right-3">
    <form id="auth_layout_language_form" action="{{ route('login.setLocale') }}" class="" method="POST">
        @csrf
        <input id="auth_layout_language_form_input" type="hidden" name="lang" value="{{ app()->getLocale() }}">
    </form>
    <div class="flex justify-end">
        <button
            class="inline-block align-middle text-center select-none font-normal whitespace-no-wrap rounded py-1 px-3 leading-normal no-underline btn-clean btn-dropdown mr-1"
            onMouseOver="this.style.backgroundColor='#e6f1f6'"
            onMouseOut="this.style.backgroundColor='white'"
            type="button" @click="openLangSwitcher = !openLangSwitcher">
            <span class="flex gap-2">
                <span style="padding-top: 5px">
                    <img class="w-6" class="align-center"
                        src="https://flagcdn.com/256x192/{{ strtolower(getFlagKey(app()->getLocale())) }}.png">
                </span>
                <span class="capitalize">{{ $selectedLanguage }}</span>
            </span>
        </button>
    </div>

    <!-- Dropdown menu -->
    <div v-if="openLangSwitcher" class="flex justify-end transition-all ease-in-out">
        <div
            class="z-10 mt-1 bg-white divide-y divide-gray-100 rounded shadow w-33 dark:bg-gray-700 dark:divide-gray-600">
            <ul class="py-1 text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownDividerButton">
                @foreach ($allowedLanguages as $key => $lang)

                    <li class="">
                        <button type="button"
                            @click="submitLangForm('auth_layout_language_form', '{{ $key }}')"
                            class="flex w-full gap-3 pl-4 pt-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                            <span class="pt-1">
                                <img class="w-5" class=""
                                            src="https://flagcdn.com/256x192/{{ strtolower(getFlagKey($key)) }}.png">
                            </span>
                            <span class="">{{ $lang }}</span></button>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
