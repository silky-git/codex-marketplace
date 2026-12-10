<x-layouts.admin>
    <x-slot name="title">{{ trans('expenses::general.name') }}</x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="setting" method="PATCH" route="expenses.settings.update">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head :title="trans('general.general')" :description="trans('expenses::general.description')" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text
                            name="number_prefix"
                            :label="trans('expenses::settings.expense_claim.prefix')"
                            :value="setting('expenses.expense_claim.number_prefix')" />

                        <x-form.group.text
                            name="number_digit"
                            :label="trans('expenses::settings.expense_claim.digit')"
                            :value="setting('expenses.expense_claim.number_digit')" />

                        <x-form.group.text
                            name="number_next"
                            :label="trans('expenses::settings.expense_claim.next')"
                            :value="setting('expenses.expense_claim.number_next')" />
                    </x-slot>
                </x-form.section>

                @can('update-expenses-settings')
                    <x-form.section>
                        <x-slot name="foot">
                            <x-form.buttons :cancel="url()->previous()" />
                        </x-slot>
                    </x-form.section>
                @endcan
            </x-form>
        </x-form.container>
    </x-slot>

    <x-script alias="expenses" file="settings" />
</x-layouts.admin>
