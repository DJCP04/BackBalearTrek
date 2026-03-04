<x-app-layout>
    {{-- HEADER SUPERIOR --}}
    <x-slot name="header">
        <div class="flex justify-between items-center px-6 py-1">
            <h2 class="text-xl font-semibold text-gray-800 leading-tight">
                {{ $user->name }} {{ $user->lastname }}
            </h2>
            <a href="{{ route('users.index') }}" class="text-gray-500 hover:text-gray-700 transition text-sm">
                Volver
            </a>
        </div>
    </x-slot>

    {{-- CONTENIDO --}}
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- TARJETA PRINCIPAL --}}
            <div class="bg-white shadow-sm border border-gray-200 rounded-lg p-8 relative "  >
                    <div class="space-y-6" style="margin: 20px">
                        {{-- TÍTULO --}}
                            <h2 class="text-xl font-bold text-gray-800 uppercase tracking-tight">
                                {{ $user->name }}  {{ $user->lastname }}
                            </h2>
                        {{-- METADATOS --}}
                        <div class="space-y-1 pt-4 text-sm text-gray-600">
                            <p><span class="font-normal">nombre:</span> {{ $user->name }}</p>
                            <p><span class="font-normal">apellido:</span> {{ $user->lastname }}</p>
                            <p><span class="font-normal">email:</span> {{ $user->email }}</p>
                            <p><span class="font-normal">dni:</span> {{ $user->dni }}</p>
                            <p><span class="font-normal">telefono:</span> {{ $user->phone }}</p>
                            <p><span class="font-normal">rol:</span> {{ $user->role ? $user->role->name : 'Sin rol' }}</p>
                            <p class="pt-4"><span class="font-normal">posted:</span> {{ $user->status == 'yes' ? 'yes' : 'no' }}</p>
                            <p class="pt-4"><span class="font-normal">created at:</span> {{ $user->created_at->format('Y-m-d H:i:s') }}</p>
                            <p class="pt-4"><span class="font-normal">updated at:</span> {{ $user->updated_at->format('Y-m-d H:i:s') }}</p>
                        </div>
                    </div>

                {{-- BOTONERA INFERIOR --}}
                    <div class="flex justify-between items-center mt-10" style="margin: 20px ">
                        <div class="flex space-x-3">
                            {{-- Botón Edit (Azul) --}}
                            <a href="{{ route('users.edit', $user->id) }}"  class="inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">

                                Edit
                            </a>
                        </div>

                        {{-- Botón Delete (Rojo - Derecha) --}}
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro?');">
                            @csrf
                            @method('DELETE')
                            {{-- <button type="submit" class="inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">

                                Delete
                            </button> --}}
                        </form>
                    </div>
            </div>
        </div>
    </div>
</x-app-layout>