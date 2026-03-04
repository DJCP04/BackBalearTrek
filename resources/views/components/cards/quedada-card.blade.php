@props([
    'meeting',
    'showUrl',
    'editUrl',
    'deleteUrl',
])

{{-- Añadimos la clase 'meeting-card' para que el JS lo encuentre --}}
<div class="meeting-card" style="margin-bottom: 20px;">
    
    <h2 class="text-xl font-bold text-gray-800 uppercase tracking-tight">
        {{ $meeting->trek->name }} 
    </h2>

    <div class="text-sm text-gray-600 space-y-1 pt-2">
        <p><span class="font-medium"><b>Dia:</b></span> {{ $meeting->day}}</p>
        <p><span class="font-medium"><b>Hora:</b></span> {{ $meeting->time}}</p>
        <p><span class="font-medium"><b>Guia:</b></span> {{ $meeting->user->name}}</p>
        <p><span class="font-medium"><b>Puntuacion:</b></span> 
            {{ $meeting->countScore > 0 ? number_format($meeting->totalScore / $meeting->countScore, 1) : 0 }}
        </p>
        <p><span class="font-medium"><b>Nombre:</b></span> {{ $meeting->trek->name}}</p>
        <p><span class="font-medium"><b>Inicio Inscripcion:</b></span> {{ $meeting->appDateIni}}</p>
        <p><span class="font-medium"><b>Final Inscripcion:</b></span> {{ $meeting->appDateEnd}}</p>
        <p><span class="font-medium"><b>created at:</b></span> {{ $meeting->created_at->format('Y-m-d H:i:s') }}</p>
        <p><span class="font-medium"><b>updated at:</b></span> {{ $meeting->updated_at->format('Y-m-d H:i:s') }}</p>
    </div>

    <div class="flex justify-between items-center pt-4">
        <div class="flex gap-6">
            {{-- COLOR CORREGIDO: bg-green-500 --}}
            <a href="{{ $showUrl }}" 
               style="background-color: green; color: white; padding: 8px 16px; border-radius: 6px; display: inline-block;">
                Show
            </a>
            {{-- COLOR CORREGIDO: bg-blue-500 --}}
            <a href="{{ $editUrl }}" 
               class="inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                Edit
            </a>
        </div>

        <form action="{{ $deleteUrl }}" method="POST" onsubmit="return confirm('¿Estás seguro?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                Delete
            </button>
        </form>
    </div>
</div>