<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateCommentRequest;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function indexApi()
    {
        try {
            $comments = Comment::with([
                'user',
                'meeting.trek',
                'images'
            ])
            ->orderBy('created_at', 'desc')
            ->get();

            return response()->json([
                'success' => true,
                'data' => $comments
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'No se pudieron obtener los comentarios',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function index()
    {
        $comments = Comment::with(['user', 'meeting.trek', 'images'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('comment.index', compact('comments')); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Comment $comment)
    {
        $comment->load(['user', 'meeting.trek', 'images']);
        return view('comment.show', compact('comment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Comment $comment)
    {
        return view('comment.edit', compact('comment'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(UpdateCommentRequest $request, Comment $comment)
{
    // 1. Obtenemos los datos validados
    $data = $request->validated();

    // 2. Actualizamos el comentario (solo los campos que le pertenecen)
    // Laravel ignorará 'name' si no está en el array $fillable del modelo Comment
    $comment->update([
        'comment' => $data['comment'],
        'status'  => $data['status'],
    ]);

    // 3. Actualizamos el nombre del usuario relacionado
    $comment->user->update([
        'name' => $data['name']
    ]);

    return redirect()->route('comments.index')
        ->with('status', "Comentario #{$comment->id} y usuario actualizados con éxito.");
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        // Borramos primero las imágenes relacionadas para evitar errores de FK
        \DB::transaction(function () use ($comment) {
            // Si la relación images tiene archivos en disco, el modelo Image debería encargarse
            // de borrarlos en su método deleting(); aquí eliminamos los registros.
            $comment->images()->delete();

            // Ahora podemos eliminar el comentario
            $comment->delete();
        });

        // Redirigimos a la lista con un mensaje de sesión (flash message)
        return redirect()->route('comments.index')
            ->with('status', 'Comment eliminado correctamente.');
    }
}
