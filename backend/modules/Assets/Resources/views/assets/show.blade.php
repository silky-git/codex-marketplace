<x-layouts.admin>
    <x-slot name="title">
        {{ $asset->name }}
    </x-slot>

    <x-slot name="favorite" title="{{ $asset->serial_number }}" icon="devices" :route="['assets.assets.show', $asset->id]"></x-slot>

    <x-slot name="buttons">

        <x-link  target="_blank" href="{{ route('assets.assets.print', $asset->id) }}" kind="custom" class="{{ theme_btn_primary() }}">
            {{ trans('general.print') }}
        </x-link>

        @can('update-assets-assets')
            <x-link href="{{ route('assets.assets.edit', $asset->id) }}">
                {{ trans('general.edit') }}
            </x-link>
        @endcan

        <x-dropdown id="dropdown-document-actions">
            <x-slot name="trigger">
                <span class="material-icons">more_horiz</span>
            </x-slot>

            @stack('button_dropdown_start')

            @can('duplicate-assets-allotments')
                @stack('button_duplicate_start')

                <x-dropdown.link href="{{ route('assets.assets.duplicate', $asset->id) }}">
                    {{ trans('general.duplicate') }}
                </x-dropdown.link>

                @stack('button_duplicate_end')
            @endcan

            @can('create-assets-allotments')
                <button type="button" class="w-full flex items-center text-purple px-1.5 h-9 leading-9 whitespace-nowrap"
                    data-action="create_allotment"
                    data-create-route="{{ route('assets.modals.asset.allotments.create', $asset->id) }}">
                    <span class="w-full h-full flex items-center rounded-md px-1.5 text-sm font-normal hover:bg-lilac-100">
                        {{ trans('assets::assets.allot') }}
                    </span>
                </button>
            @endcan

            @stack('delete_button_start')
            @can('delete-assets-assets')
                <x-delete-link :model="$asset" route="assets.assets.destroy" text="assets::general.assets" />
            @endcan
            @stack('delete_button_end')

            @stack('button_dropdown_end')
        </x-dropdown>
    </x-slot>

    <x-slot name="content">
        <x-show.container>
            <x-show.content>
                <x-show.content.left>
                    @stack('asset_category_start')
                    <div class="flex flex-col text-sm mb-5">
                        <div class="font-medium">{{ trans_choice('general.categories', 1) }}</div>
                        <span>{{ $asset->category->name }}</span>
                    </div>
                    @stack('asset_category_end')

                    @stack('asset_serial_number_start')
                    <div class="flex flex-col text-sm mb-5">
                        <div class="font-medium">{{ trans('assets::assets.serial_number') }}</div>
                        <span>{{ $asset->serial_number }}</span>
                    </div>
                    @stack('asset_serial_number_end')

                    @stack('asset_bill_start')
                    <div class="flex flex-col text-sm mb-5">
                        <div class="font-medium">{{ trans_choice('general.bills', 1) }}</div>
                        <span>
                            @if ($asset->bill_id)
                                <a
                                    href="{{ route('bills.show', $asset->bill_id) }}">{{ $asset->bill->document_number }}</a>
                            @endif
                        </span>
                    </div>
                    @stack('asset_bill_end')

                    @stack('asset_description_start')
                    <div class="flex flex-col text-sm mb-5">
                        <div class="font-medium">{{ trans('general.description') }}</div>
                        <span>{{ $asset->description }}</span>
                    </div>
                    @stack('asset_description_end')
                </x-show.content.left>

                <x-show.content.right>
                    <x-tabs active="asset_depreciation">
                        <x-slot name="navs">

                            @stack('asset_depreciation_tab_start')
                            <x-tabs.nav id="asset_depreciation" active name="{{ trans('assets::assets.asset_depreciation') }}"
                                class="relative px-8 text-sm text-black text-center pb-2 cursor-pointer transition-all border-b swiper-slide" />
                            @stack('asset_depreciation_tab_end')


                            @stack('asset_history_tab_start')
                            <x-tabs.nav id="history" name="{{ trans('assets::assets.history') }}"
                                class="relative px-8 text-sm text-black text-center pb-2 cursor-pointer transition-all border-b swiper-slide" />
                            @stack('asset_history_tab_end')

                            @stack('asset_attachment_tab_start')
                            @php($attachment = $asset->attachment ?: [])
                            @if ($attachment)
                                <x-tabs.nav id="attachment" name="{{ trans('general.attachment') }}"
                                    class="relative px-8 text-sm text-black text-center pb-2 cursor-pointer transition-all border-b swiper-slide" />
                            @endif
                            @stack('asset_attachment_tab_end')
                        </x-slot>

                        <x-slot name="content">

                            @stack('asset_depreciation_tab_content_start')
                            <x-tabs.tab id="asset_depreciation">
                                @include('assets::partials.asset.asset_depreciation')
                            </x-tabs.tab>
                            @stack('asset_depreciation_tab_content_end')

                            @stack('asset_history_tab_content_start')
                            <x-tabs.tab id="history">
                                @include('assets::partials.asset.history')
                            </x-tabs.tab>
                            @stack('asset_history_tab_content_end')

                            @stack('asset_attachment_tab_content_start')
                            <x-tabs.tab id="attachment">
                                @foreach ($attachment as $file)
                                    <x-media.file :file="$file"></x-media.file>
                                @endforeach
                            </x-tabs.tab>
                            @stack('asset_attachment_tab_content_end')
                        </x-slot>
                    </x-tabs>
                </x-show.content.right>
            </x-show.content>
        </x-show.container>
    </x-slot>

    @push('body_end')
        <div id="assets-allotments-vue-entrypoint">
            <component v-bind:is="component"></component>
        </div>
    @endpush

    <x-script alias="assets" file="assets" />
    <x-script alias="assets" file="allotments" />
</x-layouts.admin>
