<?php

namespace App\Http\Controllers;

use App\Http\Resources\Post\PostCollection;
use App\Http\Resources\Post\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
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
        $validator = Validator::make($request->all(), ['title' => ['required', 'min:5']]);
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        return response()->json($request->user()->posts()->create($request->all()), 201);
    }

    public function update(Request $request, Post $post)
    {
        $post->update($request->all());

        return response()->json($post, 200);
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return response()->json(null, 200);
    }
}
