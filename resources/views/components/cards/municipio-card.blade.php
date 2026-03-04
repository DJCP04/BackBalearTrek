@props([
    'municipio',
    'showUrl',
    'editUrl',
    'deleteUrl',
])

{{-- Añadimos la clase 'municipios-card' para que el JS lo encuentre --}}
<div class="municipios-card" style="margin-bottom: 20px;">
    
    <h2 class="text-xl font-bold text-gray-800 uppercase tracking-tight">
        {{ $municipio->name }} {{ $municipio->lastname ?? '' }}
    </h2>

    <div class="text-sm text-gray-600 space-y-1 pt-2">
        <p><span class="font-medium"><b>Nombre:</b></span> {{ $municipio->name}}</p>
        <p><span class="font-medium"><b>Isla:</b></span> {{ $municipio->island->name}}</p>
        <p><span class="font-medium"><b>Zona:</b></span> {{ $municipio->zone->name}}</p>
        <p><span class="font-medium"><b>created at:</b></span> {{ $municipio->created_at->format('Y-m-d H:i:s') }}</p>
        <p><span class="font-medium"><b>updated at:</b></span> {{ $municipio->updated_at->format('Y-m-d H:i:s') }}</p>
    </div>

    <div class="flex justify-between items-center pt-4">
        <div class="flex gap-6">
            <a href="{{ $showUrl }}" 
               style="background-color: green; color: white; padding: 8px 16px; border-radius: 6px; display: inline-block;">
                Show
            </a>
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