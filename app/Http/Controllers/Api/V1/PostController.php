<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;
use function Termwind\render;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return PostResource::collection(auth()->user()->posts()->paginate());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        $data = $request->validated();

        $data['author_id'] = auth()->id();
        $post = Post::create($data);

        return response()->json(PostResource::make($post), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        abort_if($post->author_id !== auth()->id(), 403, 'Access denied.');

        return response()->json(PostResource::make($post));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StorePostRequest $request, Post $post)
    {
        abort_if($post->author_id !== auth()->id(), 403, 'Access denied.');

        $data = $request->validated();
        $post->update($data);
        return response()->json(PostResource::make($post));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        abort_if($post->author_id !== auth()->id(), 403, 'Access denied.');

        $post->delete();
        return response()->noContent();
    }
}
