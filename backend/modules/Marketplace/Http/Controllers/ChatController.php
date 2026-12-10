<?php

namespace Modules\Marketplace\Http\Controllers;

use App\Abstracts\Http\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ChatController extends Controller
{

    public function index()
    {
        $company_id=company_id();
        return view('marketplace::chat.index',compact('company_id'));
    }


}
