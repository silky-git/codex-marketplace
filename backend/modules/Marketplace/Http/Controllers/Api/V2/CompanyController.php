<?php

namespace Modules\Marketplace\Http\Controllers\Api\V2;

use App\Models\Common\Company;
use App\Abstracts\Http\Controller;
use Illuminate\Http\JsonResponse;
use App\Jobs\Common\DeleteCompany as DeleteCompanyJob;
use Illuminate\Support\Facades\Bus;
use Exception;

class CompanyController extends Controller
{
    public function toggleStatus(int $companyId): JsonResponse
    {
        $company = Company::find($companyId);

        if (! $company) {
            return response()->json([
                'message' => 'Company not found'
            ], 404);
        }

        $company->enabled = ! $company->enabled;
        $company->save();

        return response()->json([
            'message' => $company->enabled
                ? 'Company enabled successfully'
                : 'Company disabled successfully',
            'data' => [
                'id' => $company->id,
                'enabled' => $company->enabled,
            ],
        ]);
    }

    public function destroy(int $company_id): JsonResponse
    {
        try {
        $company = Company::findOrFail($company_id);

        Bus::dispatchSync(new DeleteCompanyJob($company));

            return response()->json([
                'message' => 'Company deleted successfully',
                'data' => [
                    'id' => $company->id,
                    'deleted_at' => $company->fresh()->deleted_at,
                ],
            ]);
        } catch (Exception $e) {

            return response()->json([
                'message' => $e->getMessage(),
            ], 403);
        }
    }


}
