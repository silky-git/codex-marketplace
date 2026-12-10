<style>
    .asset-details-table {
        border-collapse: collapse;
        width: 100%;
    }

    .asset-details-table th {
        background: #e5e5e5;
        border: 1px solid #ddd;
        padding: 5px 6px;
    }

    .asset-details-table th {
        text-align: left;
    }
</style>
<table class="wid100 sec-table calc">
    <tbody>
        <tr>
            <td>
                <table class="asset-table table table-bordered ">
                    <tbody>
                        <tr>

                            <td><strong>@lang('assets::assets.identifier')</strong></td>
                            <td>{{ $asset->id }}</td>
                            <td><strong>@lang('assets::assets.depreciation_method')</strong></td>
                            <td>{{ $asset->depreciation_method_full }}</td>

                        </tr>
                        <tr>

                            <td><strong>@lang('assets::assets.name')</strong></td>
                            <td>{{ $asset->name }}</td>
                            <td><strong>@lang('assets::assets.last_depreciation_date')</strong></td>
                            <td>{{ company_date($next_depreciation_date) }}</td>

                        </tr>
                        <tr>

                            <td><strong>@lang('assets::assets.category')</strong></td>
                            <td>{{ $asset->category->name }}</td>
                            <td><strong>@lang('assets::assets.next_depreciation_date')</strong></td>
                            <td> {{ company_date(\Carbon\Carbon::parse($next_depreciation_date)->addMonth()) }}</td>

                        </tr>

                        <tr>

                            <td><strong>@lang('assets::assets.purchase_amount')</strong></td>
                            <td>@money($asset->purchase_amount, setting('default.currency'), true)</td>
                            <td><strong>@lang('assets::assets.depreciation_end_date')</strong></td>
                            <td>{{ company_date($asset->depreciation_end_date) }}</td>

                        </tr>

                        <tr>

                            <td><strong>@lang('assets::assets.salvage_value')</strong></td>
                            <td>@money($asset->salvage_value, setting('default.currency'), true)</td>
                            <td><strong>@lang('assets::assets.period')</strong></td>
                            <td>{{ $asset->depreciation_period_full }}</td>

                        </tr>

                        <tr>
                            <td><strong>@lang('assets::assets.purchase_date')</strong></td>
                            <td>{{ company_date($asset->purchase_date) }}</td>
                            @if ($asset->depreciation_method == 'straight_line')
                                <td><strong>@lang('assets::assets.depreciation_amount')</strong></td>
                                <td>@money($asset->depreciation_value, setting('default.currency'), true)</td>
                            @elseif ($asset->depreciation_method == 'declining_balance')
                                <td><strong>@lang('assets::assets.depreciation_percentage')</strong></td>
                                <td>{{ $asset->depreciation_percentage . '%' }}</td>
                            @endif
                        </tr>

                        <tr>
                            <td><strong>@lang('assets::assets.in_service_date')</strong></td>
                            <td>{{ company_date($asset->in_service_date) }}</td>
                            <td><strong>@lang('assets::assets.current_value')</strong></td>
                            <td>@money($current_amount, setting('default.currency'), true)</td>

                        </tr>

                        @if (!empty($asset->useful_life))
                            <tr>
                                <td><strong>@lang('assets::assets.useful_life')</strong></td>
                                <td colspan="3">{{ $asset->useful_life }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>


            </td>

        </tr>

    </tbody>
</table>
