<?php

namespace App\Http\Controllers\Kpi;

use App\Abstracts\Http\Controller;
use Illuminate\Http\Request;
use Modules\Marketplace\Imports\Vendors;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class VendorsController extends Controller
{


    public function bulkUpload(Request $request)
    {
        // Validate uploaded file
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $file = $request->file('file');

       try {
            // This will read Excel and call the model() method for each row
            logger()->info('Dispatching vendor import job via Excel import');
            //Excel::import(new Vendors, $file);
            Excel::queueImport(new Vendors, $file);

            return response()->json([
                'status' => true,
                'message' => 'Vendor import jobs dispatched successfully'
            ]);

        } catch (\RuntimeException $e) {

            $decoded = json_decode($e->getMessage(), true);

            // custom duplicate error
            if (is_array($decoded) && ($decoded['type'] ?? null) === 'DUPLICATE_RECORDS') 
            {
                return response()->json([
                    'status' => false,
                    'message' => 'Import failed due to existing records',
                    'duplicates' => [
                        'companies' => $decoded['companies'] ?? [],
                        'emails'    => $decoded['emails'] ?? [],
                        'both'      => $decoded['both'] ?? [],
                    ],
                ], 409);
            }

            // Unknown RuntimeException
            return response()->json([
                'status' => false,
                'message' => 'Vendor import failed',
            ], 500);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }

    }





}