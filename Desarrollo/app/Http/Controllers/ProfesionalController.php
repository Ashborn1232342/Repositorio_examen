<?php

namespace App\Http\Controllers;

use App\Models\profesional;
use Illuminate\Http\Request;
use inertia\Inertia;
class ProfesionalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return Inertia::render('profesional/Index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return Inertia::render('profesional/Create');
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
    public function show(profesional $profesional)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(profesional $profesional)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, profesional $profesional)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(profesional $profesional)
    {
        //
    }
}
