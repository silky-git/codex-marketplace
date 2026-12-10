<?php

namespace App\Http\Controllers\Kpi\Dashboard;

use App\Abstracts\Http\Controller;
use App\Models\Common\Company;
use App\Traits\DateTime;
use App\Traits\Uploads;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Utilities\Installer;

class Settings extends Controller
{

    use DateTime, Uploads;

    public $redirect_route = '';

    public $skip_keys = ['company_id', '_method', '_token', '_prefix'];

    public $file_keys = ['company.logo', 'invoice.logo'];

    public $uploaded_file_keys = ['company.uploaded_logo', 'invoice.uploaded_logo'];

    public function update(Request $request)
    {
        $fields = $request->all();

        $prefix = $request->get('_prefix', 'operator');
        $operator_company_id = $request->get('operator_company_id');

        if (empty($operator_company_id)) {
            $operator_company_id = operator_company_id();
        }

        $company = Company::find($operator_company_id);

        $total_companies = Company::count();

        foreach ($fields as $key => $value) {
            $real_key = $prefix . '.' . $key;

            // Don't process unwanted keys
            if (in_array($key, $this->skip_keys)) {
                continue;
            }

            // change dropzone middleware already uploaded file
            if (in_array($real_key, $this->uploaded_file_keys)) {
                continue;
            }

            // Process file uploads
            if (in_array($real_key, $this->file_keys)) {
                // Upload attachment
                if ($request->file($key)) {
                    $media = $this->getMedia($request->file($key), 'settings');

                    $$company->attachMedia($media, Str::snake($real_key));

                    $value = $media->id;
                }

                // Prevent reset
                if (empty($value)) {
                    continue;
                }
            }

            if ($real_key == 'default.locale') {
                if (!in_array($value, config('language.allowed'))) {
                    continue;
                }

                user()->setAttribute('locale', $value)->save();
            }

            // If only 1 company
            if ($total_companies == 1) {
                $this->oneCompany($real_key, $value);
            }

            if(is_array($value)){
                $value = json_encode($value);
            }

            $setting = operator_settings($real_key, $value);
            $setting->set($value);
            $setting->save();
        }


        $message = trans('messages.success.updated', ['type' => trans_choice('general.settings', 2)]);

        $redirect_url = !empty($this->redirect_route) ? route($this->redirect_route) : url()->previous();

        $response = [
            'status' => null,
            'success' => true,
            'error' => false,
            'message' => $message,
            'data' => null,
            'redirect' => $redirect_url,
        ];

        flash($message)->success();

        return response()->json($response);
    }


    protected function oneCompany($real_key, $value)
    {
        switch ($real_key) {
            case 'company.name':
                Installer::updateEnv(['MAIL_FROM_NAME' => '"' . $value . '"']);
                break;
            case 'company.email':
                Installer::updateEnv(['MAIL_FROM_ADDRESS' => '"' . $value . '"']);
                break;
            case 'default.locale':
                Installer::updateEnv(['APP_LOCALE' => '"' . $value . '"']);
                break;
            case 'schedule.time':
                Installer::updateEnv(['APP_SCHEDULE_TIME' => '"' . $value . '"']);
                break;
            case 'email.protocol':
                Installer::updateEnv(['MAIL_MAILER' => '"' . $value . '"']);
                break;
            case 'email.smtp_host':
                Installer::updateEnv(['MAIL_HOST' => '"' . $value . '"']);
                break;
            case 'email.smtp_port':
                Installer::updateEnv(['MAIL_PORT' => '"' . $value . '"']);
                break;
            case 'email.smtp_username':
                Installer::updateEnv(['MAIL_USERNAME' => '"' . $value . '"']);
                break;
            case 'email.smtp_password':
                Installer::updateEnv(['MAIL_PASSWORD' => '"' . $value . '"']);
                break;
            case 'email.smtp_encryption':
                Installer::updateEnv(['MAIL_ENCRYPTION' => '"' . $value . '"']);
                break;
        }
    }
}
