@props([
    'comment',
    'showUrl',
    'editUrl',
])

<div class="comment-card" style="margin-bottom: 20px;">
    <h2 class="text-xl font-bold text-gray-800 uppercase tracking-tight">
        {{ $comment->user->name }} comenta {{ $comment->meeting->trek->name }}
    </h2>
    <div class="text-sm text-gray-600 space-y-1 pt-2">
        {!! $comment->comment !!}
        <p><span class="font-medium"><b>usuario:</b></span> {{ $comment->user->name}}</p>
        <p><span class="font-medium"><b>posted:</b></span> {{ $comment->status == 'y' ? 'yes' : 'no' }}</p>
        <p><span class="font-medium"><b>created at:</b></span> {{ $comment->created_at->format('Y-m-d H:i:s') }}</p>
        <p><span class="font-medium"><b>updated at:</b></span> {{ $comment->updated_at->format('Y-m-d H:i:s') }}</p>

        @if($comment->images->count())
            <div class="pt-4">
                <p class="font-medium mb-2"><b>imágenes:</b></p>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach($comment->images as $image)
                        <img
                            src="{{ $image->url }}"
                            alt="Imagen del comentario {{ $comment->id }}"
                            class="w-full h-28 object-cover rounded-lg border border-gray-200"
                        >
                    @endforeach
                </div>
            </div>
        @endif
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
    </div>
</div>