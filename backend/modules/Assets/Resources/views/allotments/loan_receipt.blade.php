<x-layouts.print>

    <x-slot name="title">
        {{ trans_choice('assets::general.allotments', 1) . ': ' . $allotment->id }}
    </x-slot>

    <x-slot name="content">
        <div class="col-100">
            <div class="col-33 table-cell">
                {{ trans('general.date') }}: {{ Date::now()->format('d-m-Y H:i') }}
            </div>
            <div class="col-33 table-cell font-weight-bold">
                {{ trans('assets::loan_receipt.asset_loan_receipt') }}
            </div>
            <div class="col-33 table-cell">
                {{ trans('assets::loan_receipt.id_no') }}: {{ $allotment->id }}
            </div>
        </div>

        <div class="mt-3">
            <table class="table-bordered">
                <tbody>
                    <tr>
                        <td class="w-20 text-uppercase font-weight-bold">
                            {{ trans_choice('employees::general.employees', 1) }} {{ trans('general.name') }}
                        </td>
                        <td>
                            {{ $allotment->employee->contact->name }}
                        </td>
                    </tr>
                    <tr>
                        <td class="w-20 text-uppercase font-weight-bold">
                            {{ trans('assets::loan_receipt.id_no') }}
                        </td>
                        <td>
                            {{ $allotment->employee->id }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            <table class="table-bordered">
                <thead>
                    <tr>
                        <th class="font-weight-bold text-center text-nowrap">
                            {{ trans('assets::loan_receipt.serial_num') }}
                        </th>
                        <th class="font-weight-bold text-center">
                            {{ trans_choice('general.categories', 1) }}
                        </th>
                        <th class="font-weight-bold text-center">
                            {{ trans('assets::allotments.given_date') }}
                        </th>
                        <th class="font-weight-bold text-center">
                            {{ trans('assets::allotments.return_date') }}
                        </th>
                        <th class="font-weight-bold text-center">
                            {{ trans('general.description') }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            {{ $allotment->asset->serial_number }}
                        </td>
                        <td>
                            {{ $allotment->asset->category->name }}
                        </td>
                        <td class="text-nowrap">
                            {{ company_date($allotment->given_date) }}
                        </td>
                        <td class="text-nowrap">
                            {{ company_date($allotment->return_date) }}
                        </td>
                        <td>
                            {{ $allotment->asset->description }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="text font-weight-bold p-3">
            {{ trans('assets::loan_receipt.terms_1') }}
        </div>

        <div class="mt-3">
            <table style="border: 1px solid #e5e5e5; border-collapse: collapse;">
                <tbody>
                <tr>
                    <td class="w-50">
                        <div class="mb-3 font-weight-bold">{{ trans('assets::loan_receipt.manager') }}:</div>
                        <div class="mb-3 font-weight-bold">{{ trans('assets::loan_receipt.title') }}:</div>
                        <div class="mb-3 font-weight-bold">{{ trans('assets::loan_receipt.signature') }}:</div>
                    </td>
                    <td class="w-50">
                        <div class="mb-3">
                            <span class="font-weight-bold">{{ trans('assets::loan_receipt.recipient') }}:</span> {{ $allotment->employee->contact->name }}
                        </div>
                        <div class="mb-3">
                            <span class="font-weight-bold">{{ trans('assets::loan_receipt.title') }}:</span> {{ $allotment->employee->department->name }}
                        </div>
                        <div class="mb-3 font-weight-bold">{{ trans('assets::loan_receipt.signature') }}:</div>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <div class="text font-weight-bold p-3 mt-5">
            {{ trans('assets::loan_receipt.terms_2') }}
        </div>

        <div class="text font-weight-bold p-3 mt-5">
            {{ trans('assets::loan_receipt.manager') }}: ________________________
        </div>
    </x-slot>
</x-layouts.print>
