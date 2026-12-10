<div class="flex flex-col">
    <div class="w-3/12">
        <span class="d-block mr-1 mb-1 mb-md-0 text-sm font-medium">
            {{ trans('expenses::expense_claims.expense_date') }}
        </span>
    </div>
    <div class="w-3/12">
        <akaunting-date
            class="required mb-0"
            :form-classes="[{'has-error': form.errors.get('items.' + index + '.expense_date') }]"
            icon="fa fa-calendar"
            :name="'items.' + index + '.expense_date'"
            :date-config="{
                allowInput: true,
                altInput: true,
                altFormat: '{{ company_date_format() }}',
                dateFormat: 'Y-m-d',
            }"
            @interface="form.errors.clear('items.' + index + '.expense_date'); row.expense_date = $event"
            @change="onBindingItemField(index, 'expense_date')"
            required
            :form-error="form.errors.get('items.' + index + '.expense_date')"
            :value="row.expense_date"
        >
        </akaunting-date>
    </div>
</div>
