@props([
    'trek',
    'showUrl',
    'editUrl',
    'deleteUrl',
])

<div class="trek-card" style="margin-bottom: 20px;">
    
    <h2 class="text-xl font-bold text-gray-800 uppercase tracking-tight">
        {{ $trek->name }} 
    </h2>

    <div class="text-sm text-gray-600 space-y-1 pt-2">
        <p><span class="font-medium"><b>Nombre:</b></span> {{ $trek->name}}</p>
        <p><span class="font-medium"><b>Munipio:</b></span> {{ $trek->municipality->name}}</p>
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