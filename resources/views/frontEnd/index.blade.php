@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-cover bg-center relative"
     style="background-image: url('{{ asset('https://wallpaperaccess.com/full/1566057.jpg') }}')">

    {{-- Overlay --}}
    <div class="absolute inset-0 bg-black/40"></div>

    <div class="relative z-10">

        {{-- HEADER --}}
        <div class="flex justify-between items-center p-6 text-white">
            <h1 class="text-3xl font-bold">
                <b><span style="color: green">BALEAR</span>TRECK</b>
            </h1>

            <form method="GET" action="{{ route('inicio') }}" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Buscar..."
                    class="px-4 py-2 rounded border w-72 text-black">
                <input type="date" name="date" value="{{ request('date') }}" class="px-2 py-2 rounded border " style="color:black">
                <select name="place" class="px-2 py-2 rounded border " style="color:black">
                    <option value="">Lugar remarcable</option>
                    @foreach(App\Models\InterestingPlace::all() as $place)
                        <option value="{{ $place->id }}" @if(request('place') == $place->id) selected @endif>{{ $place->name }}</option>
                    @endforeach
                </select>
                <select style="color:black"name="score" class="px-10 py-2 rounded border ">
                    <option value="">Puntuación</option>
                    <option value="5" @if(request('score') == 5) selected @endif>5 estrellas</option>
                    <option value="4" @if(request('score') == 4) selected @endif>4 estrellas</option>
                    <option value="3" @if(request('score') == 3) selected @endif>3 estrellas</option>
                    <option value="2" @if(request('score') == 2) selected @endif>2 estrellas</option>
                    <option value="1" @if(request('score') == 1) selected @endif>1 estrella</option>
                </select>
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded shadow">Filtrar</button>
            </form>

            <div class="flex gap-4 items-center">
                <span>❤</span>
                <span>Español</span>
                <span>☀</span>
                <span>👤</span>
            </div>
        </div>

        {{-- FILTROS --}}
        <!-- Los filtros ahora están en el formulario de arriba -->

        {{-- TÍTULO --}}
        <div class="text-center text-green mb">
            <h2 class="text-lg font-bold tracking-widest ">
                — MALLORCA —
            </h2>
        </div>

        {{-- GRID MEETINGS (4 columnas siempre) --}}
        <div class="max-w-7xl mx-auto px-12 pb-20">
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 2rem;">

                @foreach($meetings as $meeting)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col">

                        {{-- Imagen --}}


                        {{-- Contenido --}}
                        <div class="p-4 flex-1 flex flex-col justify-between">

                            {{-- Título --}}
                            <h3 class="font-semibold text-lg mb-2">
                                {{ $meeting->trek->name }}
                            </h3>

                            {{-- Día y hora --}}
                            <div class="text-gray-600 mb-3 text-sm">
                                <p><strong>Día:</strong> {{ \Carbon\Carbon::parse($meeting->day)->format('d/m/Y') }}</p>
                                <p><strong>Hora:</strong> {{ \Carbon\Carbon::parse($meeting->time)->format('H:i') }}</p>
                            </div>

                            {{-- Rating --}}
                            <div class="text-yellow-400 mb-3">
                                ★★★★☆
                            </div>

                            {{-- Botón --}}
                            <a href="{{ route('excursion.show', $meeting->id) }}"
                               class="block text-center bg-gray-200 py-2 rounded-lg hover:bg-gray-300 mt-auto transition-colors">
                                Ver más
                            </a>

                        </div>
                    </div>
                @endforeach

            </div>
        </div>

    </div>
</div>

@endsection