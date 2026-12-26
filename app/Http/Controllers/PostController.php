<?php

namespace App\Http\Controllers;

use App\Http\Resources\PostResource;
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
        $posts = Post::with('user')->latest('id')->paginate(5);

        return PostResource::collection($posts);
    }

    public function show(Post $post)
    {
        return PostResource::make($post->load('user'));
    }

    public function store(Request $request)
    {
        $post = $request->user()->posts()->create($request->validate(self::RULES));

        return PostResource::make($post->load('user'));
    }

    public function update(Request $request, Post $post)
    {
        Gate::authorize('update', $post);

        // A field left out keeps its value.
        $post->update($request->validate(array_map(fn ($rule) => "sometimes|$rule", self::RULES)));

        return PostResource::make($post->load('user'));
    }

    public function destroy(Post $post)
    {
        Gate::authorize('delete', $post);

        $post->delete();

        return response()->noContent();
    }
}
