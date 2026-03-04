<x-app-layout>
    {{-- HEADER SUPERIOR --}}
    <x-slot name="header">
        <div class="flex justify-between items-center px-6 py-1">
            <h2 class="text-xl font-semibold text-gray-800 leading-tight">
                {{ $meeting->name }} 
            </h2>
            <a href="{{ route('Meetings.index') }}" class="text-gray-500 hover:text-gray-700 transition text-sm">
                Volver
            </a>
        </div>
    </x-slot>

    {{-- CONTENIDO --}}
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- TARJETA PRINCIPAL --}}
            <div class="bg-white shadow-sm border border-gray-200 rounded-lg p-8 relative" style="margin: 40px;">
                <div class="space-y-6"style="margin: 20px ">
                    {{-- TÍTULO --}}
                        <h2 class="text-xl font-bold text-gray-800 uppercase tracking-tight">
                            {{ $meeting->trek->name }}  
                        </h2>
                    {{-- METADATOS --}}
                        <div class="text-sm text-gray-600 space-y-1 pt-2">
                            <p><span class="font-medium">Dia:</span> {{ $meeting->day}}</p>
                            <p><span class="font-medium">Hora:</span> {{ $meeting->time}}</p>
                            <p><span class="font-medium">Guia:</span> {{ $meeting->user->name}}</p>
                            <p><span class="font-medium">Nombre:</span> {{ $meeting->trek->name}}</p>
                            <p><span class="font-medium">Inicio Inscripcion:</span> {{ $meeting->appDateIni}}</p>
                            <p><span class="font-medium">Final Inscripcion:</span> {{ $meeting->appDateEnd}}</p>
                            <p><span class="font-medium">created at:</span> {{ $meeting->created_at->format('Y-m-d H:i:s') }}</p>
                            <p><span class="font-medium">updated at:</span> {{ $meeting->updated_at->format('Y-m-d H:i:s') }}</p>
                        </div>

                {{-- BOTONERA INFERIOR --}}
                <div class="flex justify-between items-center mt-10" style="margin-top: 20px ">
                    <div class="flex space-x-3">
                        {{-- Botón Edit (Azul) --}}
                        <a href="{{ route('Meetings.edit', $meeting->id) }}"  class="inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">

                            Edit
                        </a>
                    </div>

                    {{-- Botón Delete (Rojo - Derecha) --}}
                    <form action="{{ route('Meetings.destroy', $meeting->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">

                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>