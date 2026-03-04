<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center px-4">
            <h2 class="text-2xl font-bold text-gray-800 leading-tight">
                {{ __('Gestión de Quedadas') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-6 bg-gray-50 min-h-screen">
        <div class="w-full px-4 sm:px-6 lg:px-8">
            
            @if (session('status'))
                <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 shadow-sm rounded-r-lg">
                    {{ session('status') }}
                </div>
            @endif

            {{-- --- BUSCADOR --- --}}
            <div class="mb-6 bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="w-full max-w-md relative">
                    <label for="tableSearch" class="block text-xs font-bold text-gray-500 uppercase mb-1 ml-1">Filtrar Quedada</label>
                    <div class="relative">
                        <input type="text" id="tableSearch" 
                               placeholder="Buscar por fecha, excursión..." 
                               class="block w-full px-4 py-2.5 border-2 border-gray-100 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm transition-all shadow-sm">
                    </div>
                </div>
                <div class="text-xs text-gray-400 font-medium italic pr-2" id="searchCount">
                    Mostrando todas las quedadas
                </div>
            </div>
            {{-- --- GRID DE TARJETAS --- --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 bg-white">
                <div style="margin: 40px">
                    @foreach($meetings as $meeting)
                        {{-- Añadimos la clase 'meeting-card' para que el JS lo encuentre --}}
                        <div class="meeting-card" style="margin-bottom: 20px;">
                            
                            <h2 class="text-xl font-bold text-gray-800 uppercase tracking-tight">
                                {{ $meeting->trek->name }} 
                            </h2>

                            <div class="text-sm text-gray-600 space-y-1 pt-2">
                                <p><span class="font-medium"><b>Dia:</b></span> {{ $meeting->day}}</p>
                                <p><span class="font-medium"><b>Hora:</b></span> {{ $meeting->time}}</p>
                                <p><span class="font-medium"><b>Guia:</b></span> {{ $meeting->user->name}}</p>
                                <p>
                                <span class="font-medium"><b>Puntuacion:</b></span> 
                                {{ $meeting->countScore > 0 ? number_format($meeting->totalScore / $meeting->countScore, 1) : 0 }}
                                </p>
                                <p><span class="font-medium"><b>Nombre:</b></span> {{ $meeting->trek->name}}</p>
                                <p><span class="font-medium"><b>Inicio Inscripcion:</b></span> {{ $meeting->appDateIni}}</p>
                                <p><span class="font-medium"><b>Final Inscripcion:</b></span> {{ $meeting->appDateEnd}}</p>
                                <p><span class="font-medium"><b>created at:</b></span> {{ $meeting->created_at->format('Y-m-d H:i:s') }}</p>
                                <p><span class="font-medium"><b>updated at:</b></span> {{ $meeting->updated_at->format('Y-m-d H:i:s') }}</p>
                            </div>

                            <div class="flex justify-between items-center pt-4">
                                <div class="flex gap-6">
                                    {{-- COLOR CORREGIDO: bg-green-500 --}}
                                    <a href="{{ route('Meetings.show', $meeting->id) }}" 
                                    style="background-color: green; color: white; padding: 8px 16px; border-radius: 6px; display: inline-block;">
                                        Show
                                    </a>
                                    {{-- COLOR CORREGIDO: bg-blue-500 --}}
                                    <a href="{{ route('Meetings.edit', $meeting->id) }}" 
                                    class="inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                                        Edit
                                    </a>
                                </div>
                                

                                <form action="{{ route('Meetings.destroy', $meeting->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">

                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- PAGINACIÓN --}}
            <div class="mt-6">
                {{ $meetings->links() }}
            </div>
        </div>
    </div>

    {{-- Script del Buscador --}}
    <script>
        document.getElementById('tableSearch').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const cards = document.querySelectorAll('.meeting-card');
            const countDisplay = document.getElementById('searchCount');
            let visibleCount = 0;

            cards.forEach(card => {
                const textToSearch = card.innerText.toLowerCase();
                
                if (textToSearch.includes(searchTerm)) {
                    card.style.display = "block";
                    visibleCount++;
                } else {
                    card.style.display = "none";
                }
            });

            if (searchTerm === "") {
                countDisplay.innerText = "Mostrando todas las quedadas";
                countDisplay.classList.remove('text-indigo-600');
            } else {
                countDisplay.innerText = `Resultados encontrados: ${visibleCount}`;
                countDisplay.classList.add('text-indigo-600');
            }
        });
    </script>
</x-app-layout>