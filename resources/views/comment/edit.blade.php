<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center px-6 py-1">
            <h2 class="text-xl font-semibold text-gray-800 leading-tight">
                Editar Publicación
            </h2>
            <a href="{{ route('comments.index') }}" class="text-gray-500 hover:text-gray-700 transition text-sm">
                Volver
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm border border-gray-200 rounded-lg p-8 relative">
                <div class="space-y-6" style="margin: 20px">
            
            <form action="{{ route('comments.update', $comment->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- TÍTOL --}}
                        <h2 class="text-xl font-bold text-gray-800 uppercase tracking-tight">
                            Comentario de {{ $comment->user->name }}  para {{$comment->meeting->trek->name}}
                        </h2>

                {{-- URL  --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Usuario</label>
                    <input type="text" name="name" value="{{ old('name', $comment->user->name) }}" 
                        class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white text-gray-600 focus:outline-none">
                </div>
                    {{-- PUBLICAT --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Publicat</label>
                        <select name="status" class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white focus:outline-none focus:ring-1 focus:ring-blue-500">
                            <option value="y" {{ old('status', $comment->status) == 'y' ? 'selected' : '' }}>Si</option>
                            <option value="n" {{ old('status', $comment->status) == 'n' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>
                    {{-- CONTENT (WYSIWYG con CKEditor) --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Content</label>

                        <textarea id="content"
                            name="comment"
                            class="w-full border border-gray-300 rounded-md px-10 py-4 text-gray-800">
                            {{ old('comment', $comment->comment) }}
                        </textarea>
                    </div>

                    {{-- CKEditor 5 CDN --}}
                    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

                    <script>
                        ClassicEditor
                            .create(document.querySelector('#content'), {
                                toolbar: [
                                    'undo', 'redo',
                                    '|',
                                    'bold', 'italic', 'underline',
                                    '|',
                                    'link',
                                    '|',
                                    'bulletedList', 'numberedList',
                                    '|',
                                    'outdent', 'indent',
                                    '|',
                                    'alignment'
                                ]
                            })
                            .catch(error => {
                                console.error(error);
                            });
                    </script>
                    <style>
                    .ck-editor__editable ul,
                    .ck-editor__editable ol {
                        padding-left: 1.5rem !important;
                        margin-left: 0 !important;
                    }

                    .ck-editor__editable {
                        padding-left: 1rem !important;
                        padding-right: 1rem !important;
                    }
                    </style>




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