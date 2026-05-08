<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function actors()
    {
        return view('pages.actors');
    }

    public function database()
    {
        return view('pages.database');
    }

    public function design()
    {
        return view('pages.design');
    }
}
