<x-form id="asset" route="assets.modals.asset.store">
    <x-form.group.text name="name" label="{{ trans('general.name') }}" />

    <x-form.group.select add-new name="category_id" label="{{ trans_choice('general.categories', 1) }}" :options="$categories" :path="route('modals.categories.create') . '?type=asset'" :field="['key' => 'id', 'value' => 'name']" form-group-class="sm:col-span-3 el-select-tags-pl-38" not-required />

    <x-form.group.text name="serial_number" label="{{ trans('assets::assets.serial_number') }}" not-required />

    <x-form.group.select remote name="bill_id" label="{{ trans_choice('general.bills', 1) }}" :options="$bills" remote_action="{{ route('assets.bills.index') . '?search=status:received,partial,paid' }}" not-required />

    <x-form.group.textarea name="description" label="{{ trans('general.description') }}" rows='3' not-required/>

    <x-form.group.file name="attachment" label="{{ trans('general.attachment') }}" :options="['acceptedFiles' => $file_types]" multiple="multiple" not-required />
</x-form>
