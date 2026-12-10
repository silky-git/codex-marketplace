<?php

namespace Modules\Zatca\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Abstracts\Http\Controller;
use Modules\Zatca\Objects\Setting;
use Modules\Zatca\Enums\BusinessType;
use Modules\Zatca\Models\ZatcaSetting;
use Modules\Zatca\Models\ZatcaSettingKey;
use Modules\Zatca\Jobs\ZatcaCreateSetting;
use Modules\Zatca\Services\SettingService;
use Modules\Zatca\Http\Requests\ZatcaOnboardingRequest;

class ZatcaOnboardingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $setting = ZatcaSetting::where('company_id', company_id())->first();
        $keys = ZatcaSettingKey::where('company_id', company_id())->first();
        $business_type = BusinessType::getBusinessType();
        $pcsid_date = !empty($keys->pcsid_generated_date) && !empty($keys->cert_production) ? Carbon::parse($keys->pcsid_generated_date)->addYears(5) : null; 

        return $this->response('zatca::zataca-setting', compact('setting', 'keys','business_type','pcsid_date'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('zatca::create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function store(ZatcaOnboardingRequest $request)
    {
        try {
            $data = $request->except('_token', '_method');

            $check_cr_number_is_not_empty = setting("company.cr_number");

            // Check if the CR number is empty if empty throw error message with link to settings settings.company.edit with company_id()
            if (empty($check_cr_number_is_not_empty)) {
                $msg = "please add your CR number in the <a href='" . route("settings.company.edit", ['company_id' => company_id()]) . "'><b>company settings</b></a>";
                throw new \Exception($msg);
            }

            dispatch(new ZatcaCreateSetting($data));

            $message = trans('messages.success.added', ['type' => trans_choice('zatca::general.zatca-settings', 1)]);
            return redirect()->route('zatca.on-boarding.index')->with('message', $message);
        } catch (\Exception $e) {
            \Log::error('ZATCA Onboarding Error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);

            return redirect()->route('zatca.on-boarding.index')
                ->with('error', $e->getMessage());
        }
    }


    /**
     * Show the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('zatca::show');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('zatca::edit');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        //
    }
}
