<?php

namespace App\Http\Controllers;

use App\Models\PlaceType;
use Illuminate\Http\Request;
use App\Models\InterestingPlace;
use App\Http\Requests\UpdateInterestingPlaceRequest;
use App\Http\Requests\StoreInterestingPlaceRequest;


class InterestingPlaceController extends Controller
{
    // Devuelve todos los lugares remarcables en JSON
    public function indexApi(Request $request)
    {
        $query = InterestingPlace::with('placeType')->orderBy('created_at', 'desc');

        // Filtros opcionales
        if ($request->has('type') && $request->type) {
            $query->where('place_type_id', $request->type);
        }

        if ($request->has('municipality') && $request->municipality) {
            $query->where('municipality_id', $request->municipality);
        }

        $places = $query->get()->map(function($place) {
            return [
                'id' => $place->id,
                'name' => $place->name,
                'gps' => $place->gps,
                'place_type_id' => $place->place_type_id,
                'place_type_name' => $place->placeType?->name,
                'municipality_name' => $place->municipality?->name ?? null,
            ];
        });

        return response()->json([
            'data' => $places
        ]);
    }
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $places = InterestingPlace::orderBy('created_at', 'desc')->paginate(10);
        return view('InterestingPlaces.index', compact('places')); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $placeTypes = PlaceType::all();
        return view('InterestingPlaces.create', compact('placeTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreInterestingPlaceRequest $request)
    {
        // Validación ya se realiza automáticamente al usar el FormRequest
        $validated = $request->validated();

        $place = InterestingPlace::create($validated);

        return redirect()->route('InterestingPlaces.index')
            ->with('status', "Lugar remarcable {$place->name} creado con éxito.");
    }

    /**
     * Display the specified resource.
     */
    public function show(InterestingPlace $place)
    {
        return view('InterestingPlaces.show', compact('place'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(InterestingPlace $place ) {
        $placeTypes = PlaceType::all();
        return view('InterestingPlaces.edit', compact('place', 'placeTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateInterestingPlaceRequest $request, InterestingPlace $place)
    {
        // Si llegamos aquí, los datos ya son válidos
        $place->update($request->validated());

        return redirect()->route('InterestingPlaces.index')
            ->with('status', "Lugar remarcable {$place->name} actualizado con éxito.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(InterestingPlace $place)
    {
        $place->delete();

        return redirect()->route('InterestingPlaces.index')
                        ->with('status', 'Lugar interesante eliminado correctamente.');
    }
        

}
