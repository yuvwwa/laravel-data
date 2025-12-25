<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Http\Resources\PostResource;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Список всех постов
    public function index()
    {
        // Возвращаем коллекцию постов в формате JSON через ресурс
        return PostResource::collection(Post::with('user', 'comments')->get());
    }

    // Просмотр одного поста
    public function show(Post $post)
    {
        // Возвращаем один пост в формате JSON
        return new PostResource($post->load('user', 'comments', 'images'));
    }

    // Создание поста
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|min:3',
            'content' => 'required',
            'is_published' => 'boolean',
            'user_id' => 'required|exists:users,id',
        ]);

        $post = Post::create($validated);

        return new PostResource($post);
    }

    // Обновление поста
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'sometimes|min:3',
            'content' => 'sometimes',
            'is_published' => 'boolean',
        ]);

        $post->update($validated);

        return new PostResource($post);
    }

    // Удаление поста
    public function destroy(Post $post)
    {
        $post->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
