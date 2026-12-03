<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ViewController extends Controller
{
    public function index(Request $request)
    {
        $name = $request->query('name', 'Puenteuropa');
        return view('pages.home', [
            'name' => $name 
        ]);
    }

    public function contact(Request $request)
    {
        return view('pages.contact');
    }

    public function booking(Request $request)
    {
        return view('pages.booking');
    }

    public function aboutUs(Request $request)
    {
        return view('pages.aboutUs');
    }

    public function museum(Request $request)
    {
        return view('pages.museum');
    }

    public function usuarioLogin(Request $request)
    {
        return view('pages.usuario-login');
    }
}
