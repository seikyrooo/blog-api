<?php

namespace App\Http\Controllers;

use App\Http\Resources\Post\PostCollection;
use App\Http\Resources\Post\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    private const RULES = [
        'title' => 'required|string|min:5|max:255',
        'body' => 'required|string',
    ];

    public function index()
    {
        return new PostCollection(Post::with('user')->paginate(5));
    }

    public function show($id)
    {
        $post = Post::find($id);
        if (! $post) {
            return response()->json(['message' => 'Post not found.'], 404);
        }

        return new PostResource($post);
    }

    public function store(Request $request)
    {
        $post = $request->user()->posts()->create($request->validate(self::RULES));

        return new PostResource($post);
    }

    public function update(Request $request, Post $post)
    {
        Gate::authorize('update', $post);

        // A field left out keeps its value.
        $post->update($request->validate(array_map(fn ($rule) => "sometimes|$rule", self::RULES)));

        return new PostResource($post);
    }

    public function destroy(Post $post)
    {
        Gate::authorize('delete', $post);

        $post->delete();

        return response()->noContent();
    }
}
