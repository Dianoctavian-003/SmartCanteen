<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;

class AccessController extends Controller
{
    public function index()
    {
        return view('buyer.access');
    }
}
