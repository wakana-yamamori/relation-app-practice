<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use GuzzleHttp\Psr7\Query;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with('tags')->withCount('comments');

        if ($request->filled('tag')) {
            $tagName = $request->input('tag');

            $query->whereHas('tags', function ($q) use ($tagName) {
                $q->where('name', $tagName);
            });
        }

        $posts = $query->latest()->get();

        return view('posts.index', compact('posts'));
    }

    public function show($id)
    {
        $post = Post::with(['comments', 'tags'])->findOrFail($id);

        return view('posts.show', ['post' => $post]);
    }
}

