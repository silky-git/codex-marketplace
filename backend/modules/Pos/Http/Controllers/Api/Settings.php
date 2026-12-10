<?php

namespace Modules\Pos\Http\Controllers\Api;

use App\Abstracts\Http\ApiController;
use App\Abstracts\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Pos\Http\Resources\SettingResource;
use Setting;
use Modules\Pos\Http\Requests\Api\SettingsRequest as SettingsRequest;

class Settings extends ApiController
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $settings = setting("pos.general");
        return $this->respond(new SettingResource($settings));
    }


    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(SettingsRequest $request)
    {
        $settings = setting("pos.general");
        $settings["enable_soft_pos"] = $request->enable_soft_pos;
        setting()->set("pos.general", $settings);
        setting()->save();

        return $this->respond(new SettingResource($settings));

    }


}
