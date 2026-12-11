<?php

namespace Modules\Marketplace\Http\Controllers\Api\V2;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Modules\Estimates\Models\Estimate;

class BuyerRfqController
{
    public function __invoke(Request $request, $company_id)
    {
        $user = $request->user('api');
        abort_unless($user && $user->email, 401);
        abort_unless($user->companies()->whereKey($company_id)->exists(), 403);
        $input = $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => 'nullable|string|max:32',
            'page' => 'nullable|integer|min:1',
        ]);

        // Quotes belong to selling companies. The buyer's verified email connects
        // the appropriate customer contact in each of those companies.
        $contacts = DB::table('contacts')->select('id')
            ->whereNull('deleted_at')->where('email', $user->email);
        $query = DB::table('documents')->where('type', Estimate::TYPE)
            ->whereNull('deleted_at')->whereIn('contact_id', $contacts);
        $today = now()->toDateString();
        $statusSql = "CASE WHEN status = 'draft' AND due_at < ? THEN 'expired' ELSE LOWER(status) END";
        if (!empty($input['search'])) {
            $term = preg_replace('/^RFQ-/i', '', trim($input['search']));
            $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term);
            $query->whereRaw("document_number LIKE ? ESCAPE '!'", ['%' . $escaped . '%']);
        }
        if (!empty($input['status'])) {
            $query->whereRaw($statusSql . ' = ?', [$today, strtolower($input['status'])]);
        }
        $counts = (clone $query)->selectRaw($statusSql . ' AS bucket, COUNT(*) AS amount', [$today])
            ->groupBy('bucket')->pluck('amount', 'bucket');
        $rows = $query->select(['id', 'company_id', 'document_number', 'status', 'issued_at', 'due_at', 'created_at', 'updated_at'])
            ->selectRaw($statusSql . ' AS display_status', [$today])
            ->orderByDesc('updated_at')->orderByDesc('id')->paginate(12, ['*'], 'page', $input['page'] ?? 1);
        $rows->getCollection()->transform(function ($row) {
            $row->document_number = preg_replace('/^[^-]+-/', 'RFQ-', $row->document_number);
            return $row;
        });

        return (new JsonResponse(['success' => true, 'data' => $rows->items(),
            'meta' => ['total' => $rows->total(), 'page' => $rows->currentPage(), 'per_page' => $rows->perPage()],
            'counts' => $counts]))->header('Cache-Control', 'private, no-store');
    }
}
