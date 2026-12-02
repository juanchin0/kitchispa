<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CatalogoController extends Controller
{
    /**
     * Catálogo estático de demostración (todavía sin base de datos:
     * los productos están escritos en la vista).
     */
    public function index(): View
    {
        return view('paginas.catalogo');
    }
}
