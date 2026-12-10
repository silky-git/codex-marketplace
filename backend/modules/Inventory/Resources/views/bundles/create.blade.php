<x-layouts.admin>
    <x-slot name="title">{{ trans('general.title.new', ['type' => trans_choice('inventory::general.bundle', 1)]) }}
    </x-slot>

    <x-slot name="favorite"
        title="{{ trans('general.title.new', ['type' => trans_choice('inventory::general.bundle', 1)]) }}" icon="tune"
        route="inventory.bundles.create"></x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="bundle" route="inventory.bundles.store">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text name="name" label="{{ trans('general.name') }}" />
                        <x-form.group.text name="description" label="{{ trans('general.description') }}" />
                        <x-form.group.number name="price" label="{{ trans('inventory::items.price') }}" />

                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans_choice('inventory::general.items', 2) }}" />
                    </x-slot>

                    <x-slot name="body">
                        <div class="sm:col-span-6">
                            <x-form.group.select multiple name="items_ids"
                                label="{{ trans_choice('inventory::general.items', 1) }}" :options="$items" remote
                                remote_action="{{ route('items.index') }}"
                                form-group-class="el-select-tags-pl-38" />

                        </div>
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="foot">
                        <x-form.buttons cancel-route="inventory.bundles.index" />
                    </x-slot>
                </x-form.section>
            </x-form>
        </x-form.container>
    </x-slot>

    @push('scripts_start')
        <script type="text/javascript">
            var locale = {!! json_encode(app()->getLocale()) !!};
        </script>
    @endpush

    <x-script file="inventory/bundles" />
</x-layouts.admin>
