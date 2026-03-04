<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center px-6 py-1">
            <h2 class="text-xl font-semibold text-gray-800 leading-tight">
                Crear Quedada
            </h2>
            <a href="{{ route('Municipios.index') }}" class="text-gray-500 hover:text-gray-700 transition text-sm">
                Volver
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm border border-gray-200 rounded-lg p-8 relative">
                <div class="space-y-6" style="margin: 20px">
            
            <form action="{{ route('Meetings.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Día de la quedada --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Día de la Quedada</label>
                        <input type="date" name="day" value="{{ old('day') }}" 
                            class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white focus:ring-indigo-500 focus:border-indigo-500" >
                        @error('day')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Hora --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Hora</label>
                        <input type="time" name="time" value="{{ old('time') }}" 
                            class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white" >
                        @error('time') 
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Monitor (Select dinámico) --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Monitor / Guía</label>
                        <select name="user_id" class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white" >
                            <option value="">Selecciona un monitor</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id') 
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Trek --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ruta (Trek)</label>
                        <select name="trek_id" class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white" >
                            <option value="">Selecciona una excursión</option>
                            @foreach($treks as $trek)
                                <option value="{{ $trek->id }}" {{ old('trek_id') == $trek->id ? 'selected' : '' }}>
                                    {{ $trek->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('trek_id') 
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Inicio Inscripción --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Inicio Inscripción</label>
                        <input type="datetime-local" name="appDateIni" value="{{ old('appDateIni') }}" 
                            class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white" >
                        @error('appDateIni')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Fin Inscripción --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Fin Inscripción</label>
                        <input type="datetime-local" name="appDateEnd" value="{{ old('appDateEnd') }}" 
                            class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white" >
                        @error('appDateEnd')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                {{-- BOTÓN CREAR --}}
                <div class="pt-4">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-md shadow-sm transition-colors">
                        Crear Quedada
                    </button>
                </div>

            </form>
                </div>
            </div>   
        </div>
    </div>
</x-app-layout>
