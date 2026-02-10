<?php

namespace App\Http\Controllers;

use App\Models\atencion;
use Illuminate\Http\Request;
use inertia\Inertia;
class AtencionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return Inertia::render('atencion/Index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return Inertia::render('atencion/Create');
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
    public function show(atencion $atencion)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(atencion $atencion)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, atencion $atencion)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(atencion $atencion)
    {
        //
    }
}
