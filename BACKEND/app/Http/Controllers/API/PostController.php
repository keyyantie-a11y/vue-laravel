<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(10);

        return response()->json([
            'data' => $posts
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
        ]);

        $post = new Post();
        $post->title = $request->title;
        $post->content = $request->content;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            // ensure directory exists in public
            File::ensureDirectoryExists(public_path('uploads/posts'));
            // move uploaded file to public/uploads/posts
            $file->move(public_path('uploads/posts'), $filename);
            $post->image = '/uploads/posts/' . $filename;
        }

        $post->save();

        return response()->json(['data' => $post], 201);
    }

    public function show($id)
    {
        $post = Post::findOrFail($id);

        return response()->json(['data' => $post]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
        ]);

        $post = Post::findOrFail($id);

        $post->title = $request->title;
        $post->content = $request->content;

        if ($request->hasFile('image')) {
            // delete previous image file in public if exists
            if ($post->image) {
                $previousPath = public_path(ltrim($post->image, '/'));
                if (File::exists($previousPath)) {
                    File::delete($previousPath);
                }
            }

            $file = $request->file('image');
            $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            File::ensureDirectoryExists(public_path('uploads/posts'));
            $file->move(public_path('uploads/posts'), $filename);
            $post->image = '/uploads/posts/' . $filename;
        }

        $post->save();

        return response()->json(['data' => $post]);
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        if ($post->image) {
            $previousPath = public_path(ltrim($post->image, '/'));
            if (File::exists($previousPath)) {
                File::delete($previousPath);
            }
        }

        $post->delete();

        return response()->json(null, 204);
    }
}
