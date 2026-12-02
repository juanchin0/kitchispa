<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AcercaController extends Controller
{
    /**
     * Página institucional "Acerca de".
     */
    public function index(): View
    {
        return view('paginas.acerca');
    }
}
