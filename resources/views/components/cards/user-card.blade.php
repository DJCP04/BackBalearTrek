@props([
    'user',
    'showUrl',
    'editUrl'
])

{{-- Añadimos la clase 'user-card' para que el JS lo encuentre --}}
<div class="user-card" style="margin-bottom: 20px;">
    <h2 class="text-xl font-bold text-gray-800 uppercase tracking-tight">
        {{ $user->name }} {{ $user->lastname}}
    </h2>
    <div class="text-sm text-gray-600 space-y-1 pt-2">
        <p><span class="font-medium"><b>nombre:</b></span> {{ $user->name}}</p>
        <p><span class="font-medium"><b>apellido:</b></span> {{ $user->lastname}}</p>
        <p><span class="font-medium"><b>email:</b></span> {{ $user->email}}</p>
        <p><span class="font-medium"><b>dni:</b></span> {{ $user->dni}}</p>
        <p><span class="font-medium"><b>telefono:</b></span> {{ $user->phone}}</p>
        <p><span class="font-medium"><b>rol:</b></span> {{ $user->role ? $user->role->name : 'Sin rol' }}</p>
        <p><span class="font-medium"><b>status:</b></span> {{ $user->status == 'yes' ? 'yes' : 'no' }}</p>
        <p><span class="font-medium"><b>created at:</b></span> {{ $user->created_at->format('Y-m-d H:i:s') }}</p>
        <p><span class="font-medium"><b>updated at:</b></span> {{ $user->updated_at->format('Y-m-d H:i:s') }}</p>
    </div>

    <div class="flex justify-between items-center pt-4">
        <div class="flex gap-6">
            {{-- COLOR CORREGIDO: bg-reen-500 --}}
            <a href="{{ $showUrl }}" 
               style="background-color: green; color: white; padding: 8px 16px; border-radius: 6px; display: inline-block;">
                Show
            </a>
            {{-- COLOR CORREGIDO: bg-blue-500 --}}
            <a href="{{ $editUrl }}" 
               class="inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                Edit
            </a>
        </div>
    </div>
</div>