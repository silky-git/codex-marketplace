@stack($name . '_input_start')
@props(['visibility-button' => false])
<div @class([
    'relative',
    $formGroupClass,
    'required' => $required,
    'readonly' => $readonly,
    'disabled' => $disabled,
]) @if (isset($attributes['v-show']))
    v-if="{{ $attributes['v-show'] }}"
    @endif

    @if (isset($attributes['v-disabled']))
        :class="[
            { 'disabled': {{ $attributes['v-disabled'] }} },
            { 'has-error': {{ isset($attributes['v-error']) ? $attributes['v-error'] : 'form.errors.get("' . $name . '")' }} }
        ]"
    @else
        :class="[
            { 'has-error': {{ isset($attributes['v-error']) ? $attributes['v-error'] : 'form.errors.get("' . $name . '")' }} }
        ]"
    @endif
    >
    @if (!$attributes->has('label') && !empty($label->contents))
        {!! $label ?? '' !!}
    @elseif (!empty($label))
        <x-form.label for="{{ $name }}" :required="$required">{!! $label !!}</x-form.label>
    @endif

    <div @class([$inputGroupClass])>
        @if (!$attributes->has('icon') && !empty($icon->contents))
            {!! $icon ?? '' !!}
        @elseif (!empty($icon))
            <x-form.icon icon="{{ $icon }}" />
        @endif

        <div class="relative" name="{{ 'group__' . $name }}">
            <x-form.input.password name="{{ $name }}" id="{{ $id }}" value="{{ $value }}"
                placeholder="{{ $placeholder }}"
                v-model="{{ !empty($attributes['v-model']) ? $attributes['v-model'] : (!empty($attributes['data-field']) ? 'form.' . $attributes['data-field'] . '.' . $name : 'form.' . $name) }}"
                {{ $attributes->merge($custom_attributes) }} />
            <button type="button" onclick="toggleVisibility('{{ $name }}')" class="absolute right-2.5 bottom-2 text-sm p-1 flex">
                <span name="{{ 'icon_span__' . $name }}" class="m-auto">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21">
                        </path>
                    </svg>
                </span>
            </button>
        </div>
    </div>

    @if (!$attributes->has('error') && !empty($error->contents))
        {!! $error ?? '' !!}
    @else
        <x-form.error name="{{ $name }}" {{ $attributes }} />
    @endif
</div>
@push('scripts')
    <script>
        let defaultName = '{{ $name }}';
        /**
         * Updates the icon type for the password input field
         * @return {void} - void
         */
        const updateIcon = (name) => {            
            let input = document.getElementsByName(name);
            let iconSpan = document.getElementsByName(`icon_span__${name}`);
            let closedIcon = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21">
                    </path>
                </svg>`;
            let openedIcon =
                `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>`;
            for (const element of input) {
                if (element.type == 'password') {
                    iconSpan[0].innerHTML = closedIcon;
                } else if (element.type == 'text') {
                    iconSpan[0].innerHTML = openedIcon;
                }
            }
        }

        /**
         * Toggle password visibility on/off
         * @return {void} - void
         */
        const toggleVisibility = (name) => {
            let input = document.getElementsByName(name);
            for (const element of input) {
                if (element.type == 'password') {
                    element.type = 'text';
                } else {
                    element.type = 'password';
                }
            }
            updateIcon(name);
        };

        updateIcon(defaultName); // run on load
    </script>
@endpush
@stack($name . '_input_end')



{{-- <div class="relative">
    <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
        <svg aria-hidden="true" class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
    </div>
    <input type="search" id="search" class="block p-4 pl-10 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search" required>
</div> --}}
