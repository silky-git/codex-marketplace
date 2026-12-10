<?php

namespace App\Http\Controllers\Exhibitions;

use Carbon\Carbon;
use App\Models\Common\Item;
use App\Abstracts\Http\Controller;
use Illuminate\Support\Facades\DB;
use App\Services\ExhibitionDispatchesService;

class ItemsDeclaration extends Controller
{

    //single item declaration
    public function declaration($id)
    {
        try {
            DB::beginTransaction();

            $e = new ExhibitionDispatchesService();

            $e->declareExhibitionDispatchItems($id);

            $response = [
                'success'   => true,
                'error'     => false,
                'data'      => [],
                'message'   => 'Item declared successfully',
                'redirect'  => route('inventory.items.index'),
            ];

            flash($response['message'])->success()->important();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();

            $response = [
                'success'   => false,
                'error'     => true,
                'data'      => [],
                'message'   => $th->getMessage(),
                'redirect'  => route('inventory.items.index'),
            ];
            flash($th->getMessage())->error()->important();
        }

        return response()->json($response);
    }


    //bulk items declaration
    public function bulkDeclaration()
    {
        try {
            DB::beginTransaction();

            $e = new ExhibitionDispatchesService();
            $rtn = $e->declareExhibitionDispatchItems();
            

            $response = [
                'success'   => true,
                'error'     => false,
                'data'      => [],
                'message'   => 'Items declared successfully',
                "response"    => $rtn["items_list"] ?? [],
                'redirect'  => route('inventory.items.index'),
            ];

            // flash($response['message'])->success()->important();
            DB::commit();

        } catch (\Throwable $th) {
            DB::rollback();

            $response = [
                'success'   => false,
                'error'     => true,
                'data'      => [],
                'message'   => $th->getMessage(),
                'redirect'  => route('inventory.items.index'),
            ];
            // flash($th->getMessage())->error()->important();

        }

        $jsonResponse =  response()->json($response);


        return $jsonResponse;

    }


    public function declareExhibitionDispatch()
    {
        try {
            $e = new ExhibitionDispatchesService();

            $response = $e->declareExhibitionDispatch();
            $message = (
                isset($response['header']['status']['code']) && isset($response['header']['status']['description'])
            )
                ? $response['header']['status']['code'] . " -- " . $response['header']['status']['description'] . " --  requestId " . $response['header']['requestID']
                : "Success";

            $response = [
                'success'   => true,
                'error'     => false,
                'data'      => $response["result"] ?? [],
                'message'   => $message,
                'redirect'  => route('inventory.items.index'),
            ];

            // flash($response['message'])->success()->important();

            return $response;
            // return redirect()->to($response['redirect']);
        } catch (\Throwable $th) {
            $response = [
                'success'   => false,
                'error'     => true,
                'data'      => [],
                'message'   => $th->getMessage(),
                'redirect'  => route('inventory.items.index'),
            ];
            // flash($th->getMessage())->error()->important();
            return $response;
            // return redirect()->to($response['redirect']);

        }
    }
}
