<?php

namespace Modules\Inventory\Http\Controllers;

use App\Abstracts\Http\Controller;
use Modules\Inventory\Models\History;
use Illuminate\Support\Str;

class Histories extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return Response
    */
    public function index()
    {
        $search = request('search');
        $isFilterCommand = false;

        if ($search && !empty(trim($search))) {
            $cleanSearch = trim($search, ' "\'');
            $isFilterCommand = Str::contains($cleanSearch, ':');
        }
    
        if ($search && !$isFilterCommand) {
    
            $searchTerm = strtolower($cleanSearch);
    
            $query = History::orderBy('created_at');
            
            $query->searchArabicItemName($searchTerm); 
    
            if (request()->has('dropdown') || request()->ajax()) {
                $histories = $query->get();
            } else {
                $histories = $query->paginate((int) request()->get('limit', setting('default.list_limit', '25')));
            }
    
        } else {
            $histories = History::orderBy('created_at')->collect('item.name');
        }

        return $this->response('inventory::histories.index', compact('histories'));
    }
    /**
     * Show the form for viewing the specified resource.
     *
     * @return Response
    */
    public function show()
    {
        return redirect()->route('inventory.histories.index');
    }

    /**
     * Print the history.
     *
     * @param  History $history
     *
     * @return Response
    */
    public function print(History $history)
    {
        $view = view('', compact('history'));

        return mb_convert_encoding($view, 'HTML-ENTITIES', 'UTF-8');
    }
}
