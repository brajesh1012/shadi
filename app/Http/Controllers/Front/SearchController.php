<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SearchController extends Controller
{

public function index(Request $request)
{

$filters=$request->all();

return view('frontend.search',
compact('filters'));

}

}
