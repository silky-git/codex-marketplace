<?php

namespace Modules\Marketplace\Http\Controllers\Api\V2;

use App\Abstracts\Http\Controller;
use App\Models\Auth\User;
use App\Models\Setting\Setting;

class CertificateController extends Controller
{
    public function show($userId)
    {
        try {
            $user = User::with('companies')->findOrFail($userId);
            $company = $user->companies->first();

            if (!$company) {
                return response()->json([
                    'success' => false,
                    'message' => 'No company associated with this user'
                ], 404);
            }

            $crNumber = Setting::where('company_id', $company->id)
                ->where('key', 'vendor.cr_number')
                ->value('value') ?? 'N/A';

            return response()->json([
                'success' => true,
                'data' => [
                    'item' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'company' => [
                            'id' => $company->id,
                            'name' => $company->name,
                            'cr_number' => $crNumber,
                            'enabled' => (bool)($company->enabled ?? true),
                            'created_at' => $company->created_at,
                        ]
                    ]
                ]
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Certificate not found'
            ], 404);
        } catch (\Exception $e) {
            \Log::error('Certificate fetch error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving certificate'
            ], 500);
        }
    }
}
