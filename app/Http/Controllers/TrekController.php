<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateTrekRequest;
use App\Http\Requests\StoreTrekRequest;
use App\Models\Municipality;
use App\Models\Trek;

class TrekController extends Controller
{
    /**
     * Devuelve todos los treks en JSON, incluyendo municipio de forma segura.
     */
    public function indexApi()
    {
        try {
            // Trae todos los treks con su municipio y lugares remarcables
            $treks = Trek::with(['municipality', 'interestingPlaces'])->get();

            $response = $treks->map(function ($trek) {
                return [
                    'id' => $trek->id,
                    'regNumber' => $trek->regNumber,
                    'name' => $trek->name,
                    'municipality_id' => $trek->municipality_id,
                    'municipality_name' => $trek->municipality ? $trek->municipality->name : null,
                    'interestingPlaces' => $trek->interestingPlaces->map(function ($place) {
                        return [
                            'id' => $place->id,
                            'name' => $place->name,
                            'gps' => $place->gps,
                        ];
                    })->values(),
                ];
            });

            return response()->json([
                'message' => 'Treks obtenidos correctamente',
                'data' => $response
            ], 200);

        } catch (\Exception $e) {
            // Devuelve error 500 con mensaje para debug
            return response()->json([
                'error' => 'Error al obtener los treks',
                'message' => $e->getMessage(),
                'trace' => $e->getTrace()
            ], 500);
        }
    }

    /**
     * Método normal para vista web (Laravel Blade)
     */
    public function index()
    {
        $treks = Trek::with(['municipality', 'interestingPlaces'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('treks.index', compact('treks'));
    }

    public function create()
    {
        $municipalities = Municipality::all();
        return view('treks.create', compact('municipalities'));
    }

    public function store(StoreTrekRequest $request)
    {
        $trek = Trek::create($request->validated());

        return redirect()->route('Treks.index')
            ->with('status', "Excursión {$trek->name} creada con éxito.");
    }

    public function show(Trek $trek)
    {
        $trek->load(['municipality', 'interestingPlaces']);
        return view('treks.show', compact('trek'));
    }

    public function edit(Trek $trek)
    {
        $municipalities = Municipality::all();
        return view('treks.edit', compact('trek', 'municipalities'));
    }

    public function update(UpdateTrekRequest $request, Trek $trek)
    {
        $trek->update($request->validated());

        return redirect()->route('Treks.index')
            ->with('status', "La excursión {$trek->name} se ha actualizado con éxito.");
    }

    public function destroy(Trek $trek)
    {
        $trek->delete();

        return redirect()->route('Treks.index')
            ->with('status', 'Excursión eliminada correctamente.');
    }
}