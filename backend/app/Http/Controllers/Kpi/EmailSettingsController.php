<?php

namespace App\Http\Controllers\Kpi;

use App\Abstracts\Http\Controller;
use Illuminate\Http\Request;
use App\Models\Kpi\MailSetting;
use Illuminate\Support\Facades\Artisan;

class EmailSettingsController extends Controller
{
    public function show()
    {
        // get  settings from the Databsee to show in the UI
        $settings = MailSetting::where('mail_mailer', 'smtp')->first();

        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'MAIL_MAILER'       => 'required',
            'MAIL_HOST'         => 'required',
            'MAIL_PORT'         => 'required',
            'MAIL_USERNAME'     => 'required',
            'MAIL_FROM_ADDRESS' => 'required|email',
            'MAIL_FROM_NAME'    => 'required',
        ]);

        MailSetting::updateOrCreate(
            ['mail_mailer' => $request->MAIL_MAILER],
            [
                'mail_mailer'       => $request->MAIL_MAILER,
                'mail_host'         => $request->MAIL_HOST,
                'mail_port'         => $request->MAIL_PORT,
                'mail_username'     => $request->MAIL_USERNAME,
                'mail_password'     => $request->MAIL_PASSWORD ?? mail_settings('mail_password'),
                'mail_encryption'   => $request->MAIL_ENCRYPTION,
                'mail_from_address' => $request->MAIL_FROM_ADDRESS,
                'mail_from_name'    => $request->MAIL_FROM_NAME,
                'is_active'         => 1,
            ]
        );

        Artisan::call('config:clear');

        return response()->json([
            'success' => true,
            'message' => 'Email settings updated in the database successfully!'
        ]);
    }
}
