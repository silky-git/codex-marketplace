<?php

namespace Modules\DoubleEntry\Http\Controllers;

use App\Abstracts\Http\Controller;
use App\Jobs\Install\FinishUpdate;
use Illuminate\Http\Response;
use Modules\DoubleEntry\Http\Requests\TypeRequest;
use Modules\DoubleEntry\Jobs\DeleteTypeJob;
use Modules\DoubleEntry\Models\DEClass;
use Modules\DoubleEntry\Models\Type;

class TypeSettingsController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $groupedTypes = Type::with('declass')->get()->groupBy('deClass.name');

        return view('double-entry::types_settings.index', compact('groupedTypes'));
    }


    public function create()
    {
        $classes = DEClass::pluck( 'name','id');
        $classes = $classes->mapWithKeys(function ($value, $key){
            return [$key=>__($value)];
        });
        return view('double-entry::types_settings.create', compact('classes'));
    }

    public function store(TypeRequest $request)
    {
        $type = Type::create($request->validated());
        $message = trans('messages.success.added', ['type' => trans('double-entry::general.settings.type')]);

        flash($message)->success();

        return response()->json([
            'success' => true,
            'error' => false,
            'data' => $type,
            'redirect' => route('double-entry.types-settings.index'),
            'message' => $message,
        ]);
    }

    public function edit(Type $types_setting)
    {
        if (!$types_setting->editable){
            $message = trans('messages.success.updated', ['type' => trans('double-entry::general.settings.type')]);

            flash($message)->error();
            return redirect()->route('double-entry.types-settings.index');
        }
        $classes = DEClass::pluck( 'name','id');
        $classes = $classes->mapWithKeys(function ($value, $key){
            return [$key=>__($value)];
        });
        return view('double-entry::types_settings.edit', compact('classes','types_setting'));
    }

    public function update(TypeRequest $request)
    {
        $type = Type::create($request->validated());
        $message = trans('messages.success.updated', ['type' => trans('double-entry::general.settings.type')]);

        flash($message)->success();

        return response()->json([
            'success' => true,
            'error' => false,
            'data' => $type,
            'redirect' => route('double-entry.types-settings.index'),
            'message' => $message,
        ]);
    }

    public function destroy(Type $types_setting)
    {
        if (!$types_setting->editable){
            $message = trans('messages.success.deleted', ['type' => trans('double-entry::general.settings.type')]);
            flash($message)->error();
            return redirect()->back();
        }

        try {
            $this->dispatch(new DeleteTypeJob($types_setting));
            $message = trans('messages.success.deleted', ['type' => $types_setting->name]);
            flash($message)->success();
            $json = [
                'success' => true,
                'error' => false,
                'message' => null,
                'data' => [],
                'redirect' => route('double-entry.types-settings.index')
            ];
        } catch (\Exception $e) {
            flash($e->getMessage())->error();
            $json = [
                'success' => false,
                'error' => true,
                'message' => $e->getMessage(),
                'data' => [],
                'redirect' => route('double-entry.types-settings.index')
            ];
        }

        return response()->json($json);
    }

}
