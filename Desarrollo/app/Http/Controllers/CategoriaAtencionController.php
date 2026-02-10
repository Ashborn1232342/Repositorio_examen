<?php

namespace App\Http\Controllers;

use App\Models\categoria_atencion;
use Illuminate\Http\Request;
use inertia\Inertia;
class CategoriaAtencionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return Inertia::render('categoria_atencion/Index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return Inertia::render('categoria_atencion/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(categoria_atencion $categoria_atencion)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(categoria_atencion $categoria_atencion)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, categoria_atencion $categoria_atencion)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(categoria_atencion $categoria_atencion)
    {
        //
    }
}
