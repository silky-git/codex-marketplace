<?php

namespace App\Reports\Export;

use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TaxSummaryGroup implements FromCollection, WithHeadings, WithStyles
{
    protected $tableData;

    public function __construct($tableData)
    {
        $this->tableData = $tableData;
    }

    public function collection()
    {
        if (empty($this->tableData)) {
            return collect([
                [
                    'type' => trans('demo.reports.sales_tax'),
                    'total_without_tax' => 0,
                    'amount' => 0,
                ],
                [
                    'type' => trans('demo.reports.purchase_tax'),
                    'total_without_tax' => 0,
                    'amount' => 0,
                ]
            ]);
        }

        $salesTax = [];
        $purchaseTax = [];
        if (isset($this->tableData['sales_tax']) && !is_null($this->tableData['sales_tax'])) {

            // Calculate the sum and total_without_tax by group for sales tax items
            $salesTax = collect($this->tableData['sales_tax'])->groupBy('name')->map(function ($group) {
                return [
                    'type' => trans('demo.reports.sales_tax'),
                    'total_without_tax' => $group->sum('total_without_tax'),
                    'amount' => $group->sum('amount'),
                ];
            })->values()->toArray();
        }

        // Add a total row for sales tax items
        $salesTaxTotal = [
            'type' => trans('demo.reports.total_sales_tax'),
            'total_without_tax' => collect($salesTax)->sum('total_without_tax'),
            'amount' => collect($salesTax)->sum('amount'),
        ];

        if (isset($this->tableData['purchase_tax']) && !is_null($this->tableData['purchase_tax'])) {

            // Calculate the sum and total_without_tax by group for purchase tax items
            $purchaseTax = collect($this->tableData['purchase_tax'])->groupBy('name')->map(function ($group) {
                return [
                    'type' => trans('demo.reports.purchase_tax'),
                    'total_without_tax' => $group->sum('total_without_tax'),
                    'amount' => $group->sum('amount'),
                ];
            })->values()->toArray();
        }

        // Add a total row for purchase tax items
        $purchaseTaxTotal = [
            'type' => trans('demo.reports.total_purchase_tax'),
            'total_without_tax' => collect($purchaseTax)->sum('total_without_tax'),
            'amount' => collect($purchaseTax)->sum('amount'),
        ];

        // Combine the sales and purchase tax arrays and add the total rows
        $data = array_merge($salesTax, [$salesTaxTotal], $purchaseTax, [$purchaseTaxTotal]);

        return collect($data);
    }

    public function headings(): array
    {
        return [
            '#',
            trans('demo.reports.amount'),
            trans('demo.reports.total_vat'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Get the total row index for the purchase tax items
        $purchaseTaxTotalRow = collect($this->collection())->search(function ($row) {
            // dump($row['type']);
            return $row['type'] === trans('demo.reports.total_purchase_tax');
        });

        // Set the background color of the row where type is "Total Purchase Tax"
        $sheet->getStyle('A' . ($purchaseTaxTotalRow + 2) . ':C' . ($purchaseTaxTotalRow + 2))
            ->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FFFF00');


        // Get the total row index for the purchase tax items
        $salesTaxTotalRow = collect($this->collection())->search(function ($row) {
            // dump($row['type']);
            return $row['type'] === trans('demo.reports.total_sales_tax');
        });

        // Set the background color of the row where type is "Total Purchase Tax"
        $sheet->getStyle('A' . ($salesTaxTotalRow + 2) . ':C' . ($salesTaxTotalRow + 2))
            ->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FFFF00');
    }
}
