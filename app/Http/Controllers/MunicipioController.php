<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateMunicipalityRequest;
use App\Http\Requests\StoreMunicipalityRequest;

use App\Models\Island;
use App\Models\Municipality;
use App\Models\Zone;

class MunicipioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $municipios = Municipality::orderBy('created_at', 'desc')->paginate(10);
        return view('Municipios.index', compact('municipios')); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $islands = Island::all();
        $zones = Zone::all();
        return view('Municipios.create', compact('islands', 'zones'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMunicipalityRequest $request)
    {
        $validated = $request->validated();

        $municipio = Municipality::create($validated);

        return redirect()->route('Municipios.index')
            ->with('status', "Municipio {$municipio->name} creado con éxito.");
    }

    /**
     * Display the specified resource.
     */
    public function show(Municipality $municipio)
    {
        return view('municipios.show', compact('municipio'));
    }

    // Se le pasa el id y ya se encarga de 
    public function edit(Municipality $municipio ) {
        $islands = Island::all(); 
        $zones = Zone::all(); 
        return view('municipios.edit', compact('municipio','islands','zones'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMunicipalityRequest $request,  Municipality $municipio)
    {
        // Si llegamos aquí, los datos ya son válidos
        $municipio->update($request->validated());

        return redirect()->route('Municipios.index')
            ->with('status', "El municipio {$municipio->name}  se ha actualizado con éxito.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Municipality $municipio)
    {
        $municipio->delete();

        return redirect()->route('Municipios.index')
                        ->with('status', 'Municipio eliminado correctamente.');
    }
}
