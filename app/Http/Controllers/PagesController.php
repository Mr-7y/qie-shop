<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{
    //主页显示
    public function root()
    {
        return view('pages.root');
    }
}
