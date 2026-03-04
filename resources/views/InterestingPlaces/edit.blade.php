<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center px-6 py-1">
            <h2 class="text-xl font-semibold text-gray-800 leading-tight">
                Editar Lugar Remarcable {{ $place->name }} 
            </h2>
            <a href="{{ route('InterestingPlaces.index') }}" class="text-gray-500 hover:text-gray-700 transition text-sm">
                Volver
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm border border-gray-200 rounded-lg p-8 relative">
                <div class="space-y-6" style="margin: 20px">

                    <form action="{{ route('InterestingPlaces.update', $place->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- TÍTULO --}}
                        <h2 class="text-xl font-bold text-gray-800 uppercase tracking-tight">
                            {{ $place->name }}  
                        </h2>

                        {{-- Nombre --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nombre</label>
                            <input type="text" name="name" 
                                   value="{{ old('name', $place->name) }}" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white text-gray-600 focus:outline-none @error('name') border-red-500 @enderror">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- GPS --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">GPS</label>
                            <input type="text" name="gps" 
                                   value="{{ old('gps', $place->gps) }}" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white text-gray-600 focus:outline-none @error('gps') border-red-500 @enderror">
                            @error('gps')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>                

                        {{-- Tipo de Lugar --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tipo de Lugar</label>
                            <select name="place_type_id" 
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white text-gray-600 focus:outline-none focus:ring-1 focus:ring-blue-500 @error('place_type_id') border-red-500 @enderror">
                                <option value="">Selecciona un tipo</option>
                                @foreach($placeTypes as $type)
                                    <option value="{{ $type->id }}" 
                                        {{ old('place_type_id', $place->place_type_id) == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('place_type_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- BOTÓN ACTUALIZAR --}}
                        <div class="pt-4">
                            <button type="submit" 
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-md shadow-sm transition-colors">
                                Actualizar
                            </button>
                        </div>

                    </form>
                </div>
            </div>   
        </div>
    </div>
</x-app-layout>