<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticuloController extends Controller
{
    public function index()
    {
        dd("hola");
        $articulos = \App\Models\Articulo::latest()->paginate(6);
        return view('articulos.index', compact('articulos'));
    }

    public function show($id)
    {
        $articulo = \App\Models\Articulo::findOrFail($id);
        return view('articulos.show', compact('articulo'));
    }
}
