<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center px-6 py-1">
            <h2 class="text-xl font-semibold text-gray-800 leading-tight">
                Editando Excursion {{ $trek->name }} 
            </h2>
            <a href="{{ route('Treks.index') }}" class="text-gray-500 hover:text-gray-700 transition text-sm">
                Volver
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm border border-gray-200 rounded-lg p-8 relative">
                <div class="space-y-6" style="margin: 20px">
            
            <form action="{{ route('Treks.update', $trek->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- TÍTOL --}}
                        <h2 class="text-xl font-bold text-gray-800 uppercase tracking-tight">
                            {{ $trek->name }}
                        </h2>
                {{-- Reg number--}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Reg Number</label>
                    <input type="text" name="regNumber" value="{{ old('regNumber', $trek->regNumber) }}" 
                        class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white text-gray-600 focus:outline-none " readonly>
                </div>
                {{-- Nombre --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nombre</label>
                    <input type="text" name="name" value="{{ old('name', $trek->name) }}" 
                        class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white text-gray-600 focus:outline-none">
                     @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>                
                {{-- Municipio --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Municipio</label>
                    <select name="municipality_id" 
                        class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white text-gray-600 focus:outline-none focus:ring-1 focus:ring-blue-500">
                        
                        <option value="">Selecciona un municipio</option>
                        
                        @foreach($municipalities as $municipality)
                            <option value="{{ $municipality->id }}" 
                                {{ old('municipality_id', $trek ->municipality_id) == $municipality->id ? 'selected' : '' }}>
                                {{ $municipality->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('municipality_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                {{-- BOTÓN ACTUALIZAR --}}
                <div class="pt-4">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-md shadow-sm transition-colors">
                        Actualizar
                    </button>
                </div>

            </form>
                </div>
            </div>   
        </div>
    </div>
</x-app-layout>