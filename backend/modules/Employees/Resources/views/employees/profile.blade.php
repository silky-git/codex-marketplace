<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8; charset=ISO-8859-1" />

    <title>ExcelPay Employee Profile Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.4;
            font-size: 8pt;
            margin: 20px;
            font-family: 'DejaVu Sans', sans-serif;
        }

        h1 {
            text-align: left;
            margin-bottom: 10px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .logo {
            height: 50px;
        }

        .logo-text {
            font-size: 20pt;
            font-weight: bold;
            float: right;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        th,
        td {
            border: 1px solid black;
            padding: 4px;
            text-align: left;
        }

        .no-border {
            border: none;
        }

        .underline {
            border-bottom: 1px solid black;
            padding-bottom: 2px;
        }

        .footnote {
            font-size: 8pt;
            text-align: center;
        }

        #table-attachment {
            border-collapse: collapse;
            /* Ensures no space between cells */
            width: 100%;
            /* Full width of the container */
        }

        #table-attachment td {
            text-align: center;
            /* Center align the images */
            padding: 5px;
            /* Padding around each image */
            border: none;
            /* No borders */
        }

        .qr-image {
            width: 150px;
            /* Fixed width for the images */
            height: 150px;
            /* Fixed height for the images */
            display: block;
            /* Block display to center */
            margin: 0 auto;
            /* Center the image */
        }


        /* Fixed footer for DOMPDF */
        .fixed-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background-color: #f1f1f1;
            padding: 10px;
            text-align: center;
            font-size: 8pt;
        }

        sup {
            display: block;
            /* Forces <sup> to take a full line */
            font-size: 8pt;
            /* Adjusts font size */
            line-height: 1.2;
            /* Adjust line spacing if necessary */
        }
    </style>
</head>

<body>
    <div class="header">
        <img src="{{ $employee->company_logo }}" alt="Company Logo" class="logo">
        <div class="logo-text">@setting('company.name')</div>
    </div>
    <h1>Employee Profile Form</h1>

    <!-- Employer Details Section -->
    <table>
        <tr>
            <th>Employer Name<sup>اسم صاحب العمل</sup></th>
            <td>@setting('company.name')</td>
        </tr>
        <tr>
            <th>Employer Address<sup>عنوان صاحب العمل</sup></th>
            <td>@setting('company.address')</td>
        </tr>
        <tr>
            <th>Employer Phone<sup>هاتف صاحب العمل</sup></th>
            <td>@setting('company.phone')</td>
        </tr>
    </table>

    {{-- <pre>
        @php
            print_r($employee);
        @endphp
    </pre> --}}


    <!-- Employee Information Section -->
    <h2>Employee Information<sup>معلومات الموظف</sup></h2>
    <table>
        <tr>
            <th>Employee Name<sup>اسم الموظف</sup></th>
            <td>{{ $employee->name }}</td>
        </tr>
        <tr>
            <th>Addres<sup>عنوان</sup></th>
            <td>{{ $employee->address }}</td>
        </tr>
        <tr>
            <th>Birth Day *<sup>تاريخ الميلاد *</sup></th>
            <td>{{ $employee->birth_day }}</td>
        </tr>
        <tr>
            <th>Gender<sup>الجنس</sup></th>
            <td>{{ $employee->gender }}</td>
        </tr>
        <tr>
            <th>Email<sup>البريد الإلكتروني</sup></th>
            <td>{{ $employee->email }}</td>
        </tr>
        <tr>
            <th>Mobile Number<sup>رقم الجوال</sup></th>
            <td>{{ $employee->phone_number }}</td>
        </tr>
        <tr>
            <th>Department<sup>القسم</sup></th>
            <td>{{ $employee->department->name }}</td>
        </tr>
        <tr>
            <th>Hire Date<sup>تاريخ التوظيف</sup></th>
            <td>{{ !empty($employee->hired_at) ?  company_date($employee->hired_at) : "-------" }}</td>
        </tr>
        <tr>
            <th>Termination Date<sup>تاريخ إنهاء الخدمة</sup></th>
            <td>{{ !empty($employee->termination_date) ?  company_date($employee->termination_date) : "-------" }}</td>
        </tr>
    </table>

    <!-- Salary Information Section -->
    <h2>Salary Information<sup>معلومات الراتب</sup></h2>
    <table>
        <tr>
            <th>Amount<sup>المبلغ</sup></th>
            <td>@money($employee->amount ?? 0, setting('default.currency'),true)</td>
        </tr>
        <tr>
            <th>Bank Account Number<sup>رقم الحساب البنكي</sup></th>
            <td>{{ $employee->bank_account_number ?? trans('') }}</td>
        </tr>
    </table>

    @if (!empty($employee->attachment))
        <!-- Attachment Section -->
        <div style="page-break-after: always;"></div>

        <h2>Attachment<sup>المرفقات</sup></h2>
        @php
            $imagesPerRow = 4; // Set how many images you want in each row
        @endphp
        <table id="table-attachment" style="border-collapse: collapse; width: 100%;">
            <tr>
                @foreach ($employee->attachment as $index => $attachment)
                    <td style="text-align: center; padding: 5px; border: none;">
                        <img src="data:image/svg+xml;base64,{!! base64_encode(QrCode::size(100)->generate(route('image.get', ['path' => $attachment->getDiskPath()]))) !!}" alt="QR Code {{ $index + 1 }}"
                            width="100" height="100" class="qr-image" />

                    </td>
                    @if (($index + 1) % $imagesPerRow === 0 && !$loop->last)
                        <!-- Adjust the number here for how many images you want in a row -->
            </tr>
            <tr>
    @endif
    @endforeach
    </tr>
    </table>
    @endif

    <div class="fixed-footer">
        &copy; {{ date('Y') }} Silky Systems. All rights reserved.
    </div>

</body>

</html>
