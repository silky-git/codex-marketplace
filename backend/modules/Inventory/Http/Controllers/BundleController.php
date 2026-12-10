<?php

namespace Modules\Inventory\Http\Controllers;

use App\Models\Common\Item;
use App\Traits\Jobs;
use App\Traits\Permissions;
use App\Traits\Relationships;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Modules\Inventory\Http\Requests\Bundles as Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Inventory\Http\Requests\StoreBundleRequest;
use Modules\Inventory\Jobs\Bundles\CreateBundle;
use Modules\Inventory\Jobs\Bundles\DeleteBundle;
use Modules\Inventory\Jobs\Bundles\UpdateBundle;
use Modules\Inventory\Models\Bundle;
use Modules\Inventory\Models\BundleItem;


class BundleController extends Controller
{

    use AuthorizesRequests, Jobs, Permissions, Relationships, ValidatesRequests;


    public function index()
    {
        $search = request('search');

        if ($search && !empty(trim($search))) {
            $search = strtolower($search);

            $bundles = Bundle::where('name', 'LIKE', '%' . $search . '%')
                            ->orWhere('description', 'LIKE', '%' . $search . '%')
                            ->collect();
        } else {
            $bundles = Bundle::collect();
        }

        return view('inventory::bundles.index', compact('bundles'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $items = Item::orderBy('name')->pluck('name', 'id')->take(10);
        return view('inventory::bundles.create', compact('items'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  StoreBundleRequest $request
     *
     * @return Response
     */
    public function store(StoreBundleRequest $request)
    {
        $response = $this->ajaxDispatch(new CreateBundle($request));

        if ($response['success']) {
            $response['redirect'] = route('inventory.bundles.index');

            $message = trans('messages.success.added', ['type' => trans_choice('inventory::general.bundles', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('inventory.bundles.create');

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  Bundle $variant
     *
     * @return Response
     */
    public function edit(Bundle $bundle)
    {
        $items = Item::orderBy('name')->pluck('name', 'id');
        $currentBundleItems = BundleItem::where('bundle_id', $bundle->id)->select('bundle_id','item_id')->pluck('item_id');
        return view('inventory::bundles.edit', compact('bundle', 'items','currentBundleItems'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  Bundle $bundle
     * @param  StoreBundleRequest $request
     *
     * @return Response
     */
    public function update(Bundle $bundle, StoreBundleRequest $request)
    {
        $response = $this->ajaxDispatch(new UpdateBundle($bundle, $request));
        if ($response['success']) {
            $response['redirect'] = route('inventory.bundles.index');

            $message = trans('messages.success.updated', ['type' => $bundle->name]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('inventory.bundles.edit', $bundle->id);

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  Bundle $bundle
     *
     * @return Response
     */
    public function destroy(Bundle $bundle)
    {
        $response = $this->ajaxDispatch(new DeleteBundle($bundle));

        $response['redirect'] = route('inventory.bundles.index');

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => $bundle->name]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }
}
