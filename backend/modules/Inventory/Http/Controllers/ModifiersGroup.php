<?php

namespace Modules\Inventory\Http\Controllers;


use App\Traits\Jobs;
use App\Traits\Permissions;
use App\Traits\Relationships;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Modules\Inventory\Http\Requests\ModifiersGroup as Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Inventory\Jobs\Modifiers\CreateModifiersGroup;
use Modules\Inventory\Jobs\Modifiers\DeleteModifiersGroup;
use Modules\Inventory\Jobs\Modifiers\UpdateModifiersGroup;
use Modules\Inventory\Models\ModifierGroup;
use Modules\Inventory\Models\Modifier;
use Modules\Inventory\Models\ModifierModifiers;


class ModifiersGroup extends Controller
{

    use AuthorizesRequests, Jobs, Permissions, Relationships, ValidatesRequests;


    public function index()
    {
        $search = request('search');
        $search = strtolower($search);


        if ($search && !empty(trim($search))) {
            $modifiers_group = ModifierGroup::searchArabic($search)
                                ->sortable('name')
                                ->paginate((int) request()->get('limit', setting('default.list_limit', '25')));
        } else {
            $modifiers_group = ModifierGroup::collect();
        }

        return view('inventory::modifiers-group.index', compact('modifiers_group'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $modifiers = Modifier::all()->pluck('name', 'id')->toArray();

        return view('inventory::modifiers-group.create', compact('modifiers'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request $request
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $response = $this->ajaxDispatch(new CreateModifiersGroup($request));

        if ($response['success']) {
            $response['redirect'] = route('inventory.modifiers-group.index');

            $message = trans('messages.success.added', ['type' => trans_choice('inventory::general.modifiers', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('inventory.modifiers-group.create');

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Duplicate the specified resource.
     *
     * @param  Modifier $modifier
     *
     * @return Response
     */
    public function duplicate(Modifier $modifier)
    {
        $clone = $modifier->duplicate();

        $message = trans('messages.success.duplicated', ['type' => trans_choice('inventory::general.modifiers', 1)]);

        flash($message)->success();

        return redirect()->route('inventory.modifiers-group.edit', $clone->id);
    }



    /**
     * Show the form for editing the specified resource.
     *
     * @param  ModifierGroup $modifiersGroup
     *
     * @return Response
     */
    public function edit(ModifierGroup $modifiersGroup)
    {
        $modifiers = Modifier::all()->pluck('name', 'id')->toArray();

        $selected_modifiers = ModifierModifiers::where('modifier_group_id', $modifiersGroup->id)->pluck('modifier_id')->toArray();

        $selected_modifiers = Modifier::whereIn('id', $selected_modifiers)->pluck('id')->toArray();

        return view('inventory::modifiers-group.edit', compact('modifiersGroup', 'modifiers', 'selected_modifiers'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  ModifierGroup $modifiersGroup
     * @param  Request $request
     *
     * @return Response
     */
    public function update(ModifierGroup $modifiersGroup, Request $request)
    {
        $response = $this->ajaxDispatch(new UpdateModifiersGroup($modifiersGroup, $request));

        if ($response['success']) {
            $response['redirect'] = route('inventory.modifiers-group.index');

            $message = trans('messages.success.updated', ['type' => $modifiersGroup->name]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('inventory.modifiers-group.edit', $modifiersGroup->id);

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  ModifierGroup $modifier
     *
     * @return Response
     */
    public function destroy(ModifierGroup $modifiersGroup)
    {
        $response = $this->ajaxDispatch(new DeleteModifiersGroup($modifiersGroup));

        $response['redirect'] = route('inventory.modifiers-group.index');

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => $modifiersGroup->name]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }


}
