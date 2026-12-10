<x-layouts.admin>
    <x-slot name="title">
        {{ trans('general.title.new', ['type' => trans_choice('general.categories', 1)]) }}
        @if ($type = isCategoryOfSpecificType())
            ({{ trans_choice('general.' . $type . 's', 1) }})
        @endif
    </x-slot>

    <x-slot name="favorite" title="{{ trans('general.title.new', ['type' => trans_choice('general.categories', 1)]) }}"
        icon="folder" route="{{ getCategorySettingsRoute() . '.create' }}"></x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="category" route="{{ getCategorySettingsRoute() . '.store' }}">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}"
                            description="{{ trans('categories.form_description.general') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.lang-text name="name" label="{{ trans('general.name') }}" />

                        <div class="sm:col-span-3">
                            <x-form.group.file name="picture" label="{{ trans_choice('general.pictures', 1) }}"
                                not-required form-group-class="sm:col-span-3 sm:row-span-2" />
                        </div>

                        <x-form.group.color name="color" label="{{ trans('general.color') }}" />

                        @if (! isCategoryOfSpecificType())
                        <x-form.group.select name="type" label="{{ trans_choice('general.types', 1) }}" :options="$types" :selected="config('general.types')" change="updateParentCategories" />
                        @else
                        <x-form.input.hidden name="type" value="{{ $type }}" />
                        @endif

                        <x-form.group.select name="parent_id"
                            label="{{ trans('general.parent') . ' ' . trans_choice('general.categories', 1) }}"
                            :options="isCategoryOfSpecificType() ? $categories[isCategoryOfSpecificType()] : []" not-required dynamicOptions="categoriesBasedTypes" sort-options="false"
                            v-disabled="isParentCategoryDisabled" />

                        <x-form.group.radio name="has_batches" label="{{ trans_choice('general.has_batches', 1) }}"
                            :options="[
                                '1' => trans_choice('general.yes', 1),
                                '0' => trans_choice('general.no', 1),
                            ]" checked="0" />

                        <x-form.input.hidden name="categories" value="{{ json_encode($categories) }}" />
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="foot">
                        <x-form.buttons cancel-route="{{ getCategorySettingsRoute() . '.index' }}" />
                    </x-slot>
                </x-form.section>
            </x-form>
        </x-form.container>
    </x-slot>

    @include('settings.categories.scripts')
    <x-script folder="settings" file="categories" />
</x-layouts.admin>
