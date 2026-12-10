<x-form.group.select name="warehouse_id" label="{{ trans_choice('warehouse::general.name', 1) }}"
    :options="$warehouses" required autocomplete="off"
    change="onChangeWarehouse"
    />

