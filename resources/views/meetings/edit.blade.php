<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center px-6 py-3">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Gestión de la Quedada
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Editando quedada: <span class="font-semibold text-indigo-600">{{ $meeting->trek->name }}</span>
                </p>
            </div>
            <a href="{{ route('Meetings.index') }}"
               class="inline-flex items-center px-5 py-2.5 bg-gray-800 text-white text-sm font-bold rounded-lg hover:bg-gray-700 transition shadow">
                Volver
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm border border-gray-200 rounded-lg p-8 relative">
                <div class="space-y-6" style="margin: 20px">

                    <form action="{{ route('Meetings.update', $meeting->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Día de la quedada --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Día de la Quedada</label>
                                <input type="date" name="day" value="{{ old('day', $meeting->day) }}" 
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white focus:ring-indigo-500 focus:border-indigo-500 @error('day') border-red-500 @enderror">
                                @error('day')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Hora --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Hora</label>
                                <input type="time" name="time" value="{{ old('time', $meeting->time) }}" 
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white @error('time') border-red-500 @enderror">
                                @error('time')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Monitor --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Monitor / Guía</label>
                                <select name="user_id" class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white @error('user_id') border-red-500 @enderror">
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id', $meeting->user_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Trek (solo lectura) --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Ruta (Trek)</label>
                                <input type="text" value="{{ $meeting->trek->name }}" 
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 bg-gray-100 text-gray-500 cursor-not-allowed" readonly>
                                <input type="hidden" name="trek_id" value="{{ $meeting->trek_id }}">
                                @error('trek_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Inicio Inscripción --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Inicio Inscripción</label>
                                <input type="datetime-local" name="appDateIni" 
                                       value="{{ old('appDateIni', \Carbon\Carbon::parse($meeting->appDateIni)->format('Y-m-d\TH:i')) }}" 
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white @error('appDateIni') border-red-500 @enderror">
                                @error('appDateIni')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Fin Inscripción --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Fin Inscripción</label>
                                <input type="datetime-local" name="appDateEnd" 
                                       value="{{ old('appDateEnd', \Carbon\Carbon::parse($meeting->appDateEnd)->format('Y-m-d\TH:i')) }}" 
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white @error('appDateEnd') border-red-500 @enderror">
                                @error('appDateEnd')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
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