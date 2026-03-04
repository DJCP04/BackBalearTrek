<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center px-6 py-1">
            <h2 class="text-xl font-semibold text-gray-800 leading-tight">
                Editar municipio {{ $municipio->name }} 
            </h2>
            <a href="{{ route('Municipios.index') }}" class="text-gray-500 hover:text-gray-700 transition text-sm">
                Volver
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm border border-gray-200 rounded-lg p-8" style="padding: 20px">
                <form action="{{ route('Municipios.update', $municipio->id) }}" method="POST" class="space-y-6" >
                    @csrf
                    @method('PUT')

                    {{-- Nombre --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nombre</label>
                        <input 
                            type="text" 
                            name="name" 
                            value="{{ old('name', $municipio->name) }}" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent
                                @error('name') border-red-500 @enderror"
                            placeholder="Nombre del municipio"
                        >
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Isla --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Isla</label>
                        <select name="island_id" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent
                                @error('island_id') border-red-500 @enderror">
                            <option value="">Selecciona una isla</option>
                            @foreach($islands as $island)
                                <option value="{{ $island->id }}" 
                                    {{ old('island_id', $municipio->island_id) == $island->id ? 'selected' : '' }}>
                                    {{ $island->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('island_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Zona --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Zona</label>
                        <select name="zone_id" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent
                                @error('zone_id') border-red-500 @enderror">
                            <option value="">Selecciona una zona</option>
                            @foreach($zones as $zone)
                                <option value="{{ $zone->id }}" 
                                    {{ old('zone_id', $municipio->zone_id) == $zone->id ? 'selected' : '' }}>
                                    {{ $zone->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('zone_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Botón actualizar --}}
                    <div class="flex gap-4 pt-6">
                        <button type="submit" 
                            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition-colors shadow-sm">
                            Actualizar
                        </button>
                        <a href="{{ route('Municipios.index') }}" 
                           class="flex-1 bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition-colors font-medium text-center">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>   
        </div>
    </div>
</x-app-layout>