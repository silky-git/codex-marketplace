<?php

namespace Modules\Assets\Http\Controllers\Modals;

use App\Abstracts\Http\Controller;
use App\Models\Document\Document;
use App\Models\Setting\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Modules\Assets\Http\Requests\Asset as Request;
use Modules\Assets\Jobs\CreateAsset;
use Modules\Assets\Jobs\DeleteAsset;
use Modules\Assets\Models\Asset;
use Modules\Employees\Models\Employee;

class Assets extends Controller
{
    public function __construct()
    {
        // Add CRUD permission check
        $this->middleware('permission:create-assets-assets')->only('create', 'store');
        $this->middleware('permission:delete-assets-assets')->only('destroy');
    }

    public function create(Employee $employee): JsonResponse
    {
        $file_types = $this->getFileTypes();

        $categories = $this->getCategories();

        $bills = $this->getBills();

        $html = view('assets::modals.assets.create', compact('employee', 'categories', 'file_types', 'bills'))->render();

        return response()->json([
            'success' => true,
            'error'   => false,
            'data'    => null,
            'message' => null,
            'html'    => $html,
            'title'   => trans('general.title.new', ['type' => trans_choice('assets::general.allotments', 1)]),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $response = $this->ajaxDispatch(new CreateAsset($request));

        if ($response['success']) {
            $response['redirect'] = route('assets.assets.show', $response['data']->id);

            $message = trans('messages.success.added', ['type' => trans_choice('assets::general.assets', 1)]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    public function destroy(Employee $employee, Asset $asset): JsonResponse
    {
        $response = $this->ajaxDispatch(new DeleteAsset($asset));

        $response['redirect'] = route('employees.employees.show', ['employee' => $employee->id, 'tab' => 'assets']);

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => $asset->name]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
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
}
