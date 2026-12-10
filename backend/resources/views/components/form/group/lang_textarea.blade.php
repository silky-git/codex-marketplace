@stack($name . '_input_start')
@php
$main_value = !empty($value[app()->getLocale()]) ? $value[app()->getLocale()] : '';
@endphp

@push('css')
    <style type="text/css">
        [dir="ltr"] .icon_class {
            height: 31px;
            width: 31px;
            margin-top: -9%;
            position: relative;
            right: -106%;
        }

        [dir="rtl"] .icon_class {
            height: 31px;
            width: 31px;
            margin-top: -9%;
            position: absolute;
            left: -48px;
        }

        textarea:not(#ar_SA),
        input:not(#ar_SA) {
            direction: ltr !important;
        }

        textarea#ar_SA,
        input#ar_SA {
            direction: rtl !important;
        }
    </style>
@endpush

<div class="relative sm:col-span-6">

    <label for="{{ str_replace('-', '_', app()->getLocale()) }}" class="text-black text-sm font-medium">
        {{ $label }}
    </label>
    <textarea name="{{ str_replace('-', '_', app()->getLocale()) }}" id="{{ str_replace('-', '_', app()->getLocale()) }}"
        rows="3" placeholder="{{ $label }}" data-field="{{ $name }}"
        v-model="form.{{ $name }}.{{ str_replace('-', '_', app()->getLocale()) }}"
        class="w-full h-24 text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple">{!! $main_value !!}</textarea>
    <div class="text-red text-sm mt-1 block" v-if="form.errors.has('{{ $name .  '.' . str_replace('-', '_', app()->getLocale())}}')" v-html="form.errors.get('{{ $name .  '.' . str_replace('-', '_', app()->getLocale())}}')">.</div>

    <span class="material-symbols-outlined"
        @click="attLangOnChange('{{ $name }}', '{{ json_encode($value) }}', '{{ json_encode(collect(language()->allowed())->forget(app()->getLocale())) }}')">
        <svg version="1.1" id="anna_vital_language_icon" xmlns="http://www.w3.org/2000/svg"
            xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 256 256"
            enable-background="new 0 0 256 256" xml:space="preserve" class="icon_class">
            <path
                d="M62.4,101c-1.5-2.1-2.1-3.4-1.8-3.9c0.2-0.5,1.6-0.7,3.9-0.5c2.3,0.2,4.2,0.5,5.8,0.9c1.5,0.4,2.8,1,3.8,1.7
        c1,0.7,1.8,1.5,2.3,2.6c0.6,1,1,2.3,1.4,3.7c0.7,2.8,0.5,4.7-0.5,5.7c-1.1,1-2.6,0.8-4.6-0.6c-2.1-1.4-3.9-2.8-5.5-4.2
        C65.5,105.1,63.9,103.2,62.4,101z M40.7,190.1c4.8-2.1,9-4.2,12.6-6.4c3.5-2.1,6.6-4.4,9.3-6.8c2.6-2.3,5-4.9,7-7.7
        c2-2.7,3.8-5.8,5.4-9.2c1.3,1.2,2.5,2.4,3.8,3.5c1.2,1.1,2.5,2.2,3.8,3.4c1.3,1.2,2.8,2.4,4.3,3.8c1.5,1.4,3.3,2.8,5.3,4.5
        c0.7,0.5,1.4,0.9,2.1,1c0.7,0.1,1.7,0,3.1-0.6c1.3-0.5,3-1.4,5.1-2.8c2.1-1.3,4.7-3.1,7.9-5.4c1.6-1.1,2.4-2,2.3-2.7
        c-0.1-0.7-1-1-2.7-0.9c-3.1,0.1-5.9,0.1-8.3-0.1c-2.5-0.2-5-0.6-7.4-1.4c-2.4-0.8-4.9-1.9-7.5-3.4c-2.6-1.5-5.6-3.6-9.1-6.2
        c1-3.9,1.8-8,2.4-12.4c0.3-2.5,0.6-4.3,0.8-5.6c0.2-1.2,0.5-2.4,0.9-3.3c0.3-0.8,0.4-1.4,0.5-1.9c0.1-0.5-0.1-1-0.4-1.6
        c-0.4-0.5-1-1.1-1.9-1.7c-0.9-0.6-2.2-1.4-3.9-2.3c2.4-0.9,5.1-1.7,7.9-2.6c2.7-0.9,5.7-1.8,8.8-2.7c3-0.9,4.5-1.9,4.6-3.1
        c0.1-1.2-0.9-2.3-3.2-3.5c-1.5-0.8-2.9-1.1-4.3-0.9c-1.4,0.2-3.2,0.9-5.4,2.2c-0.6,0.4-1.8,0.9-3.4,1.6c-1.7,0.7-3.6,1.5-6,2.5
        c-2.4,1-5,2-7.8,3.1c-2.9,1.1-5.8,2.2-8.7,3.2c-2.9,1.1-5.7,2-8.2,2.8c-2.6,0.8-4.6,1.4-6.1,1.6c-3.8,0.8-5.8,1.6-5.9,2.4
        c0,0.8,1.5,1.6,4.4,2.4c1.2,0.3,2.3,0.6,3.1,0.6c0.8,0.1,1.7,0.1,2.5,0c0.8-0.1,1.6-0.3,2.4-0.5c0.8-0.3,1.7-0.7,2.8-1.1
        c1.6-0.8,3.9-1.7,6.9-2.8c2.9-1,6.6-2.4,11.2-4c0.9,2.7,1.4,6,1.4,9.8c0,3.8-0.4,8.1-1.4,13c-1.3-1.1-2.7-2.3-4.2-3.6
        c-1.5-1.3-2.9-2.6-4.3-3.9c-1.6-1.5-3.2-2.5-4.7-3c-1.6-0.5-3.4-0.5-5.5,0c-3.3,0.9-5,1.9-4.9,3.1c0,1.2,1.3,1.8,3.8,1.9
        c0.9,0.1,1.8,0.3,2.7,0.6c0.9,0.3,1.9,0.9,3.2,1.8c1.3,0.9,2.9,2.2,4.7,3.8c1.8,1.6,4.2,3.7,7,6.3c-1.2,2.9-2.6,5.6-4.1,8
        c-1.5,2.5-3.4,5-5.5,7.3c-2.2,2.4-4.7,4.8-7.7,7.2c-3,2.5-6.6,5.1-10.8,7.8c-4.3,2.8-6.5,4.7-6.5,5.6C35,192.1,37,191.7,40.7,190.1z
         M250.5,81.8v165.3l-111.6-36.4L10.5,253.4V76.1l29.9-10V10.4l81.2,28.7L231.3,2.6v73.1L250.5,81.8z M124.2,50.6L22.3,84.6v152.2
        l101.9-33.9V50.6L124.2,50.6z M219.4,71.9V19L138.1,46L219.4,71.9z M227,201.9L196.5,92L176,85.6l-30.9,90.8l18.9,5.9l5.8-18.7
        l31.9,10l5.7,22.3L227,201.9z M174.8,147.7l22.2,6.9l-10.9-42.9L174.8,147.7z" />
        </svg>
    </span>

</div>

<akaunting-modal :show="att_lang_modal_show.{{ $name }} == true"
    @cancel="onCancelAttLangModal('{{ $name }}')" :title="'{{ ucfirst($name) }}'"
    :button_cancel="'{{ trans('general.button.save') }}'" :button_delete="'{{ trans('general.button.cancel') }}'">
    <template #modal-body>
        <div class="py-1 px-5 bg-body">
            <x-form id="{{ $name }}LangForm" method="POST">
                @foreach (collect(language()->allowed())->forget(app()->getLocale()) as $key => $item)
                    @php
                        $set_val = !empty($value[str_replace('_', '-', $key)]) ? $value[str_replace('_', '-', $key)] : '';
                    @endphp
                    <x-form.group.textarea name="{{ str_replace('-', '_', $key) }}"
                        label="{{ $label }}  ({{ $item }})" data-field="{{ $name }}"
                        value="{{ $set_val }}" />
                @endforeach
            </x-form>
        </div>
    </template>

    <template #card-footer>
        <div class="p-5 bg-body rounded-bl-lg rounded-br-lg border-gray-300">
            <div class="flex items-center justify-end">
                <button type="button"
                    class="relative px-6 py-1.5 bg-green hover:bg-green-700 text-white rounded-lg disabled:bg-green-100"
                    @click="attLangformSubmit('{{ $name }}')">
                    <div class="aka-loader"></div><span>{{ trans('general.confirm') }}</span>
                </button>
            </div>
        </div>
    </template>
</akaunting-modal>
@stack($name . '_input_end')
