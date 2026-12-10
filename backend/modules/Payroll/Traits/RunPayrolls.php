<?php

namespace Modules\Payroll\Traits;

use App\Models\Common\Media;
use App\Utilities\Modules;
use App\Traits\DateTime;
use Date;
use File;
use Illuminate\Support\Facades\Log;
use Image;
use Intervention\Image\Exception\NotReadableException;
use Illuminate\Support\Facades\Storage;
use Modules\Payroll\Models\RunPayroll\RunPayroll;
use Modules\Payroll\Models\Setting\PayItem;

trait RunPayrolls
{
    use DateTime;

    /**
     * Generate next run payroll number
     *
     * @return string
     */
    public function getNextRunPayrollNumber()
    {
        $prefix = setting('payroll.run_payroll_prefix', 'PR-');
        $next = setting('payroll.run_payroll_next', '1');
        $digit = setting('payroll.run_payroll_digit', '5');

        $number = $prefix . str_pad($next, $digit, '0', STR_PAD_LEFT);

        return $number;
    }

    /**
     * Increase the next run payroll number
     */
    public function increaseNextRunPayrollNumber()
    {
        // Update next run payroll number
        $next = setting('payroll.run_payroll_next', 1) + 1;

        setting(['payroll.run_payroll_next' => $next]);
        setting()->save();
    }

    public function getLogo()
    {
        $media = Media::find(setting('company.logo'));

        if (!empty($media)) {
            $path = $media->getDiskPath();

            if (Storage::missing($path)) {
                return $logo;
            }
        } else {
            $path = base_path('public/img/company.png');
        }

        try {
            $image = Image::cache(function($image) use ($media, $path) {
                $width = setting('invoice.logo_size_width');
                $height = setting('invoice.logo_size_height');

                if ($media) {
                    $image->make(Storage::get($path))->resize($width, $height)->encode();
                } else {
                    $image->make($path)->resize($width, $height)->encode();
                }
            });
        } catch (NotReadableException | \Exception $e) {
            Log::info('Company ID: ' . company_id() . ' modules/Payroll/RunPayroll/PaySlips.php exception.');
            Log::info($e->getMessage());

            $path = base_path('public/img/company.png');

            $image = Image::cache(function($image) use ($path) {
                $width = setting('invoice.logo_size_width');
                $height = setting('invoice.logo_size_height');

                $image->make($path)->resize($width, $height)->encode();
            });
        }

        if (empty($image)) {
            return $logo;
        }

        $extension = File::extension($path);

        return 'data:image/' . $extension . ';base64,' . base64_encode($image);
    }

    public function getPaySlipData(RunPayroll $runPayroll, $employee_id): array
    {
        $run_payroll_employee = $runPayroll->employees()
            ->where('employee_id', $employee_id)
            ->first();

        $pay_types = PayItem::pluck('pay_item','id');

        $benefits = $deductions = [];

        $_benefits = $run_payroll_employee->benefits()->where('run_payroll_id', $runPayroll->id)->get();
        foreach ($_benefits as $benefit) {
            $benefits[] = [
                'name' => $pay_types[$benefit->type],
                'amount' => money($benefit->amount, $runPayroll->currency_code, true)->format()
            ];
        }

        $_deductions = $run_payroll_employee->deductions()->where('run_payroll_id', $runPayroll->id)->get();
        foreach ($_deductions as $deduction) {
            $deductions[] = [
                'name' => $pay_types[$deduction->type],
                'amount' => money($deduction->amount, $runPayroll->currency_code, true)->format()
            ];
        }

        $payment_methods = Modules::getPaymentMethods();

        // Share date format
        $date_format = user() ? $this->getCompanyDateFormat() : 'd F Y';

        return [
            'name' => $run_payroll_employee->employee->contact->name,
            'location' => $run_payroll_employee->employee->contact->location,
            'phone' => $run_payroll_employee->employee->contact->phone,
            'email' => $run_payroll_employee->employee->contact->email,
            'logo' => $this->getLogo(),
            'payment_date' => Date::parse($runPayroll->payment_date)->format($date_format),
            'tax_number' => $run_payroll_employee->employee->contact->tax_number ?? '-',
            'bank_account_number' => $run_payroll_employee->employee->bank_account_number ?? '-',
            'payment_method' => $payment_methods[$runPayroll->payment_method],
            'department' => $run_payroll_employee->employee->department->name,
            'from_date' => Date::parse($runPayroll->from_date)->format($date_format),
            'to_date' => Date::parse($runPayroll->to_date)->format($date_format),
            'salary' => money($run_payroll_employee->salary, $runPayroll->currency_code, true)->format(),
            'benefits' => $benefits,
            'deductions' => $deductions,
            'total' => money($run_payroll_employee->total, $runPayroll->currency_code, true)->format()
        ];
    }
}
