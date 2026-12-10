<?php

namespace Modules\Assets\Http\Controllers;

use App\Models\Setting\Category;
use Modules\Assets\Models\Asset;
use App\Models\Document\Document;
use Illuminate\Http\JsonResponse;
use App\Abstracts\Http\Controller;
use Illuminate\Support\Collection;
use Modules\Assets\Jobs\CreateAsset;
use Modules\Assets\Jobs\DeleteAsset;
use Modules\Assets\Jobs\UpdateAsset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request as BaseRequest;
use Modules\Assets\Http\Requests\Asset as Request;
use Carbon\Carbon;
use Termwind\Components\Dd;
use Illuminate\Support\Str;

class Assets extends Controller
{

    public function index(\Illuminate\Http\Request $request)
    {
        $search = $request->query->get('search');
        $isFilterCommand = false;
        
        $query = Asset::with(['category', 'latest_allotment']);

        if ($search && !empty(trim($search))) {
            $cleanSearch = trim($search, ' "\'');
            $isFilterCommand = Str::contains($cleanSearch, ':'); 
        }

        if ($search && !$isFilterCommand) {

            $lowerCleanSearch = strtolower($cleanSearch);
            $likeTerm = '%' . $lowerCleanSearch . '%';
            
            $query->where(function($q) use ($likeTerm) {

                $q->where('name', 'LIKE', $likeTerm); 
                
                $q->orWhere(function ($jsonGroupQ) use ($likeTerm) {
                    
                    $jsonGroupQ->whereRaw('JSON_VALID(name) = 1')
                                ->where(function ($jsonSearchQ) use ($likeTerm) {
                                    $jsonSearchQ->whereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar-SA\""))) LIKE ?', [$likeTerm])
                                                ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar\""))) LIKE ?', [$likeTerm]);
                                    $jsonSearchQ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en-GB\""))) LIKE ?', [$likeTerm])
                                                ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en\""))) LIKE ?', [$likeTerm]);
                                });
                });
            });

            if (request()->has('dropdown') || request()->ajax()) {
                $assets = $query->get();
            } else {
                $assets = $query->paginate((int) request()->get('limit', 25));
            }

        } else {
            
            request()->query->replace([
                'search' => str_replace('employee.id', 'employee.employee_id', $search),
            ]);
            
            $assets = $query->collect();

            request()->query->replace([
                'search' => $search,
            ]);
        }
        
        return $this->response('assets::assets.index', compact('assets'));
    }


    public function create()
    {
        $file_types = $this->getFileTypes();

        $categories = $this->getCategories();

        $bills = $this->getBills();

        $deprecation_method = trans()->get('assets::assets.depreciation_methods');

        return view('assets::assets.create', compact('categories', 'file_types', 'bills', 'deprecation_method'));
    }

    public function store(Request $request): JsonResponse
    {
        $response = $this->ajaxDispatch(new CreateAsset($request));

        if ($response['success']) {
            $response['redirect'] = route('assets.assets.index');

            $message = trans('messages.success.added', ['type' => trans_choice('assets::general.assets', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('assets.assets.create');

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    public function show(Asset $asset)
    {

        $asset->load(['category', 'bill']);

        $allotments = $asset->allotments()->orderBy('given_date')->get();

        return view('assets::assets.show', compact('asset', 'allotments'));
    }

    public function edit(Asset $asset)
    {
        $file_types = $this->getFileTypes();

        $categories = $this->getCategories();

        $bills = $this->getBills();

        $deprecation_method = trans()->get('assets::assets.depreciation_methods');

        return view('assets::assets.edit', compact('asset', 'categories', 'file_types', 'bills',"deprecation_method"));
    }

    public function update(Asset $asset, Request $request): JsonResponse
    {
        $response = $this->ajaxDispatch(new UpdateAsset($asset, $request));

        if ($response['success']) {
            $response['redirect'] = route('assets.assets.index');

            $message = trans('messages.success.updated', ['type' => $asset->name]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('assets.assets.edit', $asset->id);

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    public function destroy(Asset $asset): JsonResponse
    {
        $response = $this->ajaxDispatch(new DeleteAsset($asset));

        $response['redirect'] = route('assets.assets.index');

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => $asset->name]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    public function duplicate(Asset $asset): RedirectResponse
    {
        $clone = $asset->duplicate();

        $message = trans('messages.success.duplicated', ['type' => trans_choice('assets::general.assets', 1)]);

        flash($message)->success();

        return redirect()->route('assets.assets.edit', $clone->id);
    }

    private function getFileTypes(): string
    {
        $file_types = [];

        $file_type_mimes = explode(',', config('filesystems.mimes'));

        foreach ($file_type_mimes as $mime) {
            $file_types[] = '.' . $mime;
        }

        return implode(',', $file_types);
    }

    private function getCategories(): Collection
    {
        return Category::type('asset')
            ->enabled()
            ->orderBy('name')
            ->take(setting('default.select_limit'))
            ->pluck('name', 'id');
    }

    protected function getBills(): Collection
    {
        return Document::bill()
            ->whereIn('status', ['received', 'partial', 'paid'])
            ->take(setting('default.select_limit'))
            ->pluck('document_number', 'id');
    }


    public function preview(Asset $asset, BaseRequest $request)
    {
        $company = company();
        $asset->purchase_date = $asset->bill->issued_at;
        $asset->purchase_amount = $asset->bill->amount;
        return view('assets::assets.pdf.pdf', ['asset' => $asset, 'company' => $company])->render();

    }

    public function print(Asset $asset, BaseRequest $request)
    {
        $company = company();
        $asset->purchase_date = $asset->bill->issued_at;
        $asset->purchase_amount = $asset->bill->amount;

        return view('assets::assets.pdf.pdf', [
            'asset' => $asset,
            'company' => $company,
            'print' => true
        ]);
    }
}
