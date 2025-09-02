<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Events\PostCreated;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        return Post::with('user', 'comments')->latest()->get();
    }

    public function store(Request $request)
    {
    
        $data = $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
  
        $path = null;
        // if ($request->hasFile('image')) {
        //     $path = $request->file('image')->store('posts', 'public');
        // }
        if ($request->hasFile('image')) {
            // save image to storage/app/public/posts
            $path = $request->file('image')->store('posts', 'public');

            // only store file name in DB
            // $post->image = basename($path);
        }
        $data = array_merge($data,['image'=>basename($path)]);
   
        // Fire event (next step)
        $post = $request->user()->posts()->create($data);
        event(new PostCreated($post));
        $imageUrl = $post->image ? Storage::url('posts/'.$post->image) : null;
      
       // $post = array_merge($post->toArray(), ['image_url' => $imageUrl]);
        return response()->json($post,201);
    }

    public function show(Post $post)
    {
        return $post->load('user', 'comments.user');
    }

    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post); // optional: add policy

        $data = $request->validate([
            'title'   => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
        ]);

        $post->update($data);

        return response()->json($post);
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post); // optional: add policy

        $post->delete();

        return response()->json(['message' => 'Post deleted']);
    }
}

