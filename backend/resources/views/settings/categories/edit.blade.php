<x-layouts.admin>
    <x-slot name="title">
        {{ trans('general.title.edit', ['type' => trans_choice('general.categories', 1)]) }}
        @if ($type = isCategoryOfSpecificType())
            ({{ trans_choice('general.' . $type . 's', 1) }})
        @endif
    </x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="category" method="PATCH" :route="[getCategorySettingsRoute() . '.update', $category->id]" :model="$category">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}"
                            description="{{ trans('categories.form_description.general') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.lang-text name="name" label="{{ trans('general.name') }}" :value="$category->getTranslations('name')" />

                        <div class="sm:col-span-3">
                            <x-form.group.file name="picture" label="{{ trans_choice('general.pictures', 1) }}"
                                not-required form-group-class="sm:col-span-3 sm:row-span-2" />
                        </div>

                        <x-form.group.color name="color" label="{{ trans('general.color') }}" />

                        @if (!isCategoryOfSpecificType())
                            @if ($type_disabled)
                                <x-form.group.select name="type" label="{{ trans_choice('general.types', 1) }}"
                                    :options="$types" disabled />

                                <input type="hidden" name="type" value="{{ $category->type }}" />
                            @else
                                <x-form.group.select name="type" label="{{ trans_choice('general.types', 1) }}"
                                    :options="$types" change="updateParentCategories" />
                            @endif
                        @endif

                        <x-form.group.select name="parent_id"
                            label="{{ trans('general.parent') . ' ' . trans_choice('general.categories', 1) }}"
                            :options="$categories[$category->type]" not-required dynamicOptions="categoriesBasedTypes" sort-options="false"
                            v-disabled="isParentCategoryDisabled" />

                        <x-form.group.radio name="has_batches" label="{{ trans_choice('general.has_batches', 1) }}"
                            :options="[
                                '1' => trans_choice('general.yes', 1),
                                '0' => trans_choice('general.no', 1),
                            ]" checked="{{ $category->has_batches }}" />

                        <x-form.input.hidden name="categories" value="{{ json_encode($categories) }}" />
                        <x-form.input.hidden name="parent_category_id" :value="$category->parent_id" />
                    </x-slot>
                </x-form.section>

                <x-form.group.switch name="enabled" label="{{ trans('general.enabled') }}" />

                @can('update-settings-categories')
                    <x-form.section>
                        <x-slot name="foot">
                            <x-form.buttons cancel-route="{{ getCategorySettingsRoute() . '.index' }}" />
                        </x-slot>
                    </x-form.section>
                @endcan
            </x-form>
        </x-form.container>
    </x-slot>

    @include('settings.categories.scripts')
    <x-script folder="settings" file="categories" />
</x-layouts.admin>
