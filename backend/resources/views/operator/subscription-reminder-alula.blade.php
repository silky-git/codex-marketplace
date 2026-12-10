<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Expiry Reminder</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #ffffff;
            border: 1px solid #eaeaea;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #d9534f;
            /* Bootstrap danger color */
        }

        p {
            font-size: 16px;
            line-height: 1.5;
        }

        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #999999;
            text-align: center;
            /* Center-align footer content */
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #eaeaea;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .footer img {
            max-width: 100px;
            /* Adjust logo size */
            margin-top: 10px;
            /* Space above the logo */
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Subscription Expiry Reminder</h1>
        <p>Dear Hewar Group Tenants Admin,</p>
        <p>Your tenants' subscription will expire in <strong>{{$daysRemaining}} days</strong>. Please renew their subscription to avoid
            any service interruptions.</p>
        <p>If you have any questions or need assistance, please do not hesitate to contact us at <a
                href="mailto:hello@silkysys.com">hello@silkysys.com</a> or call us at <a
                href="tel:0593870864">0593870864</a>.</p>


        {{-- <h2>Tenant Subscription Details</h2>
        <table>
            <thead>
                <tr>
                    <th>Tenant Name</th>
                    <th>Subscription Start Date</th>
                    <th>Subscription End Date</th>
                </tr>
            </thead>
            <tbody>

                @if (!empty($tenants))
                @foreach ($tenants as $item)
                    <tr>
                        <td>{{ $item }}</td>
                        <td>{{ $start_date }}</td>
                        <td>{{ $end_date }}</td>
                    </tr>
                @endforeach

                @else

                <tr>
                    <td colspan="3">No tenants found</td>
                </tr>

                @endif


            </tbody>
        </table> --}}

        <p>Thank you for being a valued customer!</p>
        <div class="footer">
            <p>Sincerely,</p>
            <p>The Silky Systems Team</p>
            <img src="data:image/png;base64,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"
                alt="Silky Systems Logo">
        </div>
    </div>
</body>

</html>
