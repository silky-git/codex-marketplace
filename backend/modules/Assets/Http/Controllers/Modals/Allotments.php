<?php

namespace Modules\Assets\Http\Controllers\Modals;

use App\Abstracts\Http\Controller;
use App\Models\Common\Contact;
use Illuminate\Http\JsonResponse;
use Modules\Assets\Http\Requests\Allotment as Request;
use Modules\Assets\Jobs\CreateAllotment;
use Modules\Assets\Jobs\DeleteAllotment;
use Modules\Assets\Jobs\UpdateAllotment;
use Modules\Assets\Models\Allotment;
use Modules\Assets\Models\Asset;
use Modules\Assets\Notifications\AllotmentNotice;
use Modules\Employees\Models\Employee;

class Allotments extends Controller
{
    public function __construct()
    {
        // Add CRUD permission check
        $this->middleware('permission:create-assets-allotments')->only('create', 'store', 'duplicate', 'import');
        $this->middleware('permission:read-assets-allotments')->only('index', 'show', 'edit', 'export');
        $this->middleware('permission:update-assets-allotments')->only('update', 'enable', 'disable');
        $this->middleware('permission:delete-assets-allotments')->only('destroy');
    }

    public function destroy(Allotment $allotment): JsonResponse
    {
        $response = $this->ajaxDispatch(new DeleteAllotment($allotment));

        $response['redirect'] = route('assets.assets.show', $allotment->asset_id);

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => trans_choice('assets::general.allotments', 1)]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    public function edit(Allotment $allotment): JsonResponse
    {
        $contacts = Contact::where('type', 'employee')
            ->enabled()
            ->orderBy('name')
            ->take(setting('default.select_limit'))
            ->pluck('name', 'id');

        $html = view('assets::modals.allotments.edit', compact('allotment', 'contacts'))->render();

        return response()->json([
            'success' => true,
            'error'   => false,
            'data'    => null,
            'message' => null,
            'html'    => $html,
            'title'   => trans('general.title.edit', ['type' => trans_choice('assets::general.allotments', 1)]),
        ]);
    }

    public function update(Allotment $allotment, Request $request): JsonResponse
    {
        $response = $this->ajaxDispatch(new UpdateAllotment($allotment, $request));

        $response['redirect'] = route('assets.assets.show', $allotment->asset_id);

        if ($response['success']) {
            $message = trans('messages.success.updated', ['type' => trans_choice('assets::general.allotments', 1)]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    public function create(Asset $asset, Employee $employee = null): JsonResponse
    {
        $contacts = Contact::where('type', 'employee')
            ->enabled()
            ->orderBy('name')
            ->take(setting('default.select_limit'))
            ->pluck('name', 'id');

        $employee_contact_id = $employee ? $employee->contact_id : null;

        $html = view('assets::modals.allotments.create', compact('asset', 'contacts', 'employee_contact_id', 'employee'))->render();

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
        $employee_id = $request->input('employee_id');

        $response = $this->ajaxDispatch(new CreateAllotment($request));

        if ($employee_id) {
            $response['redirect'] = route('employees.employees.show', ['employee' => $employee_id, 'tab' => 'assets']);
        } else {
            $response['redirect'] = route('assets.assets.show', $request->get('asset_id'));
        }

        if ($response['success']) {
            $message = trans('messages.success.added', ['type' => trans_choice('assets::general.allotments', 1)]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    public function prepareNotice(Allotment $allotment): JsonResponse
    {
        return response()->json([
            'success' => true,
            'error'   => false,
            'data'    => null,
            'message' => null,
            'html'    => view('assets::modals.allotments.prepare_notice', ['allotment' => $allotment, 'notification' => new AllotmentNotice($allotment)])->render(),
            'title'   => trans('assets::allotments.send_mail'),
            'buttons' => [
                'cancel'  => [
                    'text'  => trans('general.cancel'),
                ],
                'confirm' => [
                    'text'  => trans('general.send'),
                ]
            ],
        ]);
    }

    public function sendNotice(Allotment $allotment, \App\Http\Requests\Common\CustomMail $request): JsonResponse
    {
        $allotment->employee->contact->notify(new AllotmentNotice($allotment, $request->only(['to', 'subject', 'body'])));

        flash(trans('assets::allotments.messages.email_sent'))->success();

        return response()->json([
            'success'  => true,
            'error'    => false,
            'data'     => null,
            'message'  => null,
            'redirect' => route('assets.assets.show', $allotment->asset_id),
        ]);
    }
}
