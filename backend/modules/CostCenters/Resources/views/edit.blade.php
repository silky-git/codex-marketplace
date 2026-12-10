<x-layouts.admin>
    <x-slot name="title">
        {{ trans('general.title.edit', ['type' => trans_choice('cost-centers::general.title', 1)]) }}
    </x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="cost-centers" method="PATCH" :route="['cost-centers.cost-centers.update', $cost_center->id]"
                :model="$cost_center">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}"
                            description="{{ trans('cost-centers::general.form_description.cost-centers.general') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.lang-text name="name" label="{{ trans('general.name') }}" :value="$cost_center->getTranslations('name')" />

                        <x-form.group.text name="code" :label="trans('general.code')" />

                        <x-form.group.toggle name="is_sub_cost_center"
                            label="{{ ucwords(trans('general.is')) . ' ' . trans('double-entry::general.sub') . '-' . trans_choice('general.accounts', 1) }}?" />

                        <x-form.group.select name="parent_id" :label="trans_choice('double-entry::general.parents', 1) .
                            ' ' .
                            trans_choice('general.accounts', 1)" v-disabled="!isSubCostCenter"
                            :options="$parents" not-required />

                        <x-form.group.lang_textarea name="description" :value="$cost_center->getTranslations('description')" label="{{ trans('general.description') }}"
                            not-required />


                        <x-form.group.switch name="enabled" :label="trans('general.enabled')"/>

                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="foot">
                        <x-form.buttons :cancel="url()->previous()" />
                    </x-slot>
                </x-form.section>
            </x-form>
        </x-form.container>
    </x-slot>
    <x-script file="cost-center/cost-center" />
</x-layouts.admin>
