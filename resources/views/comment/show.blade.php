<x-app-layout>
    {{-- HEADER SUPERIOR --}}
    <x-slot name="header">
        <div class="flex justify-between items-center px-6 py-1">
            <h2 class="text-xl font-semibold text-gray-800 leading-tight">
                Publicación de: {{ strtoupper($comment->user->name) }}
            </h2>
            <a href="{{ route('comments.index') }}" class="text-gray-500 hover:text-gray-700 transition text-sm">
                Volver
            </a>
        </div>
    </x-slot>

    {{-- CONTENIDO --}}
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- TARJETA PRINCIPAL --}}
            <div class="bg-white shadow-sm border border-gray-200 rounded-lg p-8 relative" style="margin: 40px;">
                <div class="space-y-6" style="margin: 20px ">
                    {{-- TÍTULO --}}
                        <h2 class="text-xl font-bold text-gray-800 uppercase tracking-tight">
                            Comentario de {{ $comment->user->name }}  para {{$comment->meeting->trek->name}}
                        </h2>
                    {{-- METADATOS --}}
                    <div class="space-y-1 pt-4 text-sm text-gray-600">
                        <p class="text-lg prose max-w-none  "> {!! $comment->comment !!}</p>
                        <p><span class="font-normal">usuario:</span> {{ $comment->user->name }}</p>
                        <p class="pt-4"><span class="font-normal">posted:</span> {{ $comment->status == 'yes' ? 'yes' : 'no' }}</p>
                        <p class="pt-4"><span class="font-normal">created at:</span> {{ $comment->created_at->format('Y-m-d H:i:s') }}</p>
                        <p class="pt-4"><span class="font-normal">updated at:</span> {{ $comment->updated_at->format('Y-m-d H:i:s') }}</p>

                        @if($comment->images->count())
                            <div class="pt-4">
                                <p class="font-normal mb-2">imágenes:</p>
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                                    @foreach($comment->images as $image)
                                        <img
                                            src="{{ $image->url }}"
                                            alt="Imagen del comentario {{ $comment->id }}"
                                            class="w-full h-36 object-cover rounded-lg border border-gray-200"
                                        >
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- BOTONERA INFERIOR --}}
                <div class="flex justify-between items-center mt-10" style="margin: 20px ">
                    <div class="flex space-x-3">
                        {{-- Botón Edit (Azul) --}}
                        <a href="{{ route('comments.edit', $comment->id) }}"  class="inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">

                            Edit
                        </a>
                    </div>

                    {{-- Botón Delete (Rojo - Derecha) --}}
                    <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">

                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>