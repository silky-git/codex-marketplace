<x-layouts.admin>
    <x-slot name="title">
        {{ trans('vendor-statement::general.vendors_statement', ['name' => $vendor->name]) }}
    </x-slot>

    <x-slot name="moreButtons">
        <x-vendor-statement::more-buttons :vendor="$vendor"/>
    </x-slot>

    <x-slot name="content">
        <div class="flex gap-4">
            <div class="w-1/3">
                <x-form.container>
                    <x-form id="category" method="PUT" :route="['vendor-statement.statement.update', $vendor->id]">
                        <div class="flex flex-col my-2">
                            <div class="w-full">
                                <x-form.group.date name="dateFrom" :value="$dateFrom"
                                                   label="{{ trans('vendor-statement::general.from') }}"/>
                            </div>

                            <x-form.group.date name="dateUntil" :value="$dateUntil"
                                               label="{{ trans('vendor-statement::general.until') }}"/>
                        </div>

                        <x-form.buttons :cancel-route="['vendors.show', $vendor->id]"/>
                    </x-form>
                </x-form.container>
            </div>
            <div class="w-2/3 shadow p-4">
                <x-vendor-statement::template :vendor="$vendor" :date-until="$dateUntil" :date-from="$dateFrom"/>
            </div>
        </div>

    </x-slot>

    @push('stylesheet')
        <link rel="stylesheet" href="{{ asset('public/css/print.css?v=' . version('short')) }}" type="text/css">
    @endpush
    <x-script folder="settings" file="categories"/>

</x-layouts.admin>
