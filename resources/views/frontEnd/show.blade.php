@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-cover bg-center py-10"
     style="background-image: url('{{ asset('images/background.jpg') }}')">

    <div class="max-w-6xl mx-auto bg-gray-200 rounded-xl shadow-lg p-8">

        {{-- Título --}}
        <h1 class="text-3xl font-bold mb-6 text-gray-800">
            {{ $meeting->title }}
        </h1>

        <div class="grid md:grid-cols-2 gap-8 items-start">

            {{-- Imagen --}}
            <div>
                @if($meeting->image)
                    <img src="{{ asset('storage/' . $meeting->image) }}"
                         class="w-full h-96 object-cover rounded-lg shadow-md">
                @else
                    <img src="https://via.placeholder.com/600x400"
                         class="w-full h-96 object-cover rounded-lg shadow-md">
                @endif
            </div>

            {{-- Información --}}
            <div class="flex flex-col justify-between h-full">

                <div>
                    <p class="text-gray-700 mb-6 leading-relaxed">
                        {{ $meeting->description }}
                    </p>

                    <div class="space-y-2 text-gray-800">
                        <p><strong>Día:</strong> {{ \Carbon\Carbon::parse($meeting->date)->format('d/m/Y') }}</p>
                        <p><strong>Hora:</strong> {{ $meeting->time }}</p>
                        <p><strong>Lugar:</strong> {{ $meeting->location }}</p>
                    </div>
                </div>

                {{-- Botón reservar --}}
                <div class="mt-8">
                    <form method="POST">
                        @csrf
                        <button type="submit"
                                class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg shadow-md transition">
                            Reservar
                        </button>
                    </form>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection
