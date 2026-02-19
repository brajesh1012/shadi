<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{

public function show($id)
{

// future DB data fetch yaha hoga

return view('frontend.profile',

compact('id'));

}

}
