<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function sobre()
    {
        return view('sobre');
    }

    public function produtos()
    {
        return view('produtos');
    }

    public function contato()
    {
        return view('contato');
    }

    public function usuario($nome)
    {
        return view('usuario', compact('nome'));
    }

    public function produto($id)
    {
        return view('produto', compact('id'));
    }
}