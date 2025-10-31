<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function nintendo()
    {
        return view('Product Page.nintendo');
    }

    public function cards()
    {
        return view('Product Page.card');
    }
}
