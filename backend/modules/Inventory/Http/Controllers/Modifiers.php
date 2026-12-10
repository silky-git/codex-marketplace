<?php

namespace Modules\Inventory\Http\Controllers;


use App\Traits\Jobs;
use App\Models\Setting\Tax;
use App\Traits\Permissions;
use App\Traits\Relationships;
use Illuminate\Http\Response;
// use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Inventory\Models\Modifier;
use Modules\Inventory\Jobs\Modifiers\CreateModifiers;
use Modules\Inventory\Jobs\Modifiers\DeleteModifiers;
use Modules\Inventory\Jobs\Modifiers\UpdateModifiers;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Modules\Inventory\Http\Requests\Modifiers as Request;

class Modifiers extends Controller
{
    use AuthorizesRequests, Jobs, Permissions, Relationships, ValidatesRequests;


    public function index()
    {
        $search = request('search');
        $search = strtolower($search);

        if ($search && !empty(trim($search))) {
            $modifiers = Modifier::searchArabic($search)
                                ->sortable('name')
                                ->paginate((int) request()->get('limit', setting('default.list_limit', '25')));
        } else {
            $modifiers = Modifier::collect();
        }

        return view('inventory::modifiers.index', compact('modifiers'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $types = [
            trans('inventory::modifiers.types.choose') => [
                'select' => trans('inventory::modifiers.types.select'),
                'radio' => trans('inventory::modifiers.types.radio'),
                'checkbox' => trans('inventory::modifiers.types.checkbox')
            ],
            trans('inventory::modifiers.types.input') => [
                'text' => trans('inventory::modifiers.types.text'),
                'textarea' => trans('inventory::modifiers.types.textarea')
            ],
        ];

        $taxes = Tax::enabled()->orderBy('name')->get()->pluck('title', 'id');

        return view('inventory::modifiers.create', compact('types', 'taxes'));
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
        $response = $this->ajaxDispatch(new CreateModifiers($request));

        if ($response['success']) {
            $response['redirect'] = route('inventory.modifiers.index');

            $message = trans('messages.success.added', ['type' => trans_choice('inventory::general.modifiers', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('inventory.modifiers.create');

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

        return redirect()->route('inventory.modifiers.edit', $clone->id);
    }



    /**
     * Show the form for editing the specified resource.
     *
     * @param  Modifier $variant
     *
     * @return Response
     */
    public function edit(Modifier $modifier)
    {
        $types = [
            trans('inventory::modifiers.types.choose') => [
                'select' => trans('inventory::modifiers.types.select'),
                'radio' => trans('inventory::modifiers.types.radio'),
                'checkbox' => trans('inventory::modifiers.types.checkbox')
            ],
            trans('inventory::modifiers.types.input') => [
                'text' => trans('inventory::modifiers.types.text'),
                'textarea' => trans('inventory::modifiers.types.textarea')
            ],
        ];

        $taxes = Tax::enabled()->orderBy('name')->get()->pluck('title', 'id');
        $selected_tax = $modifier->taxes->pluck('tax_id')->toArray();

        return view('inventory::modifiers.edit', compact('modifier', 'types', 'taxes', 'selected_tax'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  Modifier $modifier
     * @param  Request $request
     *
     * @return Response
     */
    public function update(Modifier $modifier, Request $request)
    {
        $response = $this->ajaxDispatch(new UpdateModifiers($modifier, $request));

        if ($response['success']) {
            $response['redirect'] = route('inventory.modifiers.index');

            $message = trans('messages.success.updated', ['type' => $modifier->name]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('inventory.modifiers.edit', $modifier->id);

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  Modifier $modifier
     *
     * @return Response
     */
    public function destroy(Modifier $modifier)
    {
        $response = $this->ajaxDispatch(new DeleteModifiers($modifier));

        $response['redirect'] = route('inventory.modifiers.index');

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => $modifier->name]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }


}
