<table class="wid100 section-head">
    <tbody>
        <tr>
            <td class="asset-center">
                <div class="reports-header">
                    <div class="report-title-name">@lang('assets::assets.asset_detailed_report')</div>
                    <div class="report-title-daterange"><strong
                            class="report-date">{{ company_date(Date('Y-m-d')) }}</strong></div>
                    <div class="report-title-company"> {{ $company->name }} </div>
                    <div class="report-title-company">@lang('assets::assets.asset_name') {{ $asset->name }}</div>
                    <div class="report-title-address">{{ $company->address }}</div>
                </div>
            </td>
        </tr>
    </tbody>
</table>
