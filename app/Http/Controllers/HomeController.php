<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Página de inicio de KitChispa.
     */
    public function index(): View
    {
        return view('paginas.inicio');
    }
}
