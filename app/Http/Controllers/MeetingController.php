<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateMeetingRequest;
use App\Http\Requests\StoreMeetingRequest;
use App\Models\Meeting;
use App\Models\Trek;
use App\Models\User;
use Illuminate\Http\Request;

class MeetingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function indexApi()
    {
        $meetings = Meeting::with([
            'trek.municipality.island',
            'user'
        ])
        ->orderBy('day', 'desc')
        ->get();

        return response()->json([
            'data' => $meetings
        ]);
    }

    public function index()
    {
        $meetings = Meeting::orderBy('day', 'desc')->paginate(10);
        return view('meetings.index', compact('meetings')); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        $treks = Trek::all();
        return view('meetings.create', compact('users', 'treks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMeetingRequest $request)
    {
        // Solo tomamos los datos validados desde el Request
        $meeting = Meeting::create($request->validated());

        return redirect()->route('Meetings.index')
            ->with('status', "Quedada creada con éxito para la excursión {$meeting->trek->name}.");
    }

    /**
     * Display the specified resource.
     */
    public function show(Meeting $meeting)
    {
        return view('meetings.show',compact('meeting'));
    }
    
    //Show para front
    public function showApi(Meeting $meeting)
    {
        try {
            $meeting->load([
                'trek' => function($q) {
                    $q->with(['municipality.island']);
                },
                'user',
                'comments.user',
            ]);

            $meeting->puntuacioTotal =
                $meeting->countScore > 0
                    ? round($meeting->totalScore / $meeting->countScore, 1)
                    : 0;

            return response()->json([
                'success' => true,
                'data' => $meeting,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'No se pudo obtener la reunión',
                'error' => $e->getMessage(),
            ], 500);
        }
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Meeting $meeting) {
        $users = User::all(); 
        $treks = Trek::all();
        return view('meetings.edit', compact('meeting', 'users', 'treks'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMeetingRequest $request,  Meeting $meeting)
    {
        // Si llegamos aquí, los datos ya son válidos
        $meeting->update($request->validated());

        return redirect()->route('Meetings.index')
            ->with('status', "La quedada {$meeting->trek->name}  se ha actualizado con éxito.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Meeting $meeting)
    {
        $meeting->delete();

        return redirect()->route('Meetings.index')
                        ->with('status', 'Quedada eliminada correctamente.');
    }
}
