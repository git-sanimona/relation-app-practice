<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Tag;

class PostController extends Controller
{
    //Eager Loading
    public function index(Request $request)
    {
        $query = Post::with('tags')->withCount('comments');

        //タグの絞り込み
        if ($request->has('tags')) {
            $tagName = $request->tag;
            $query->WhereHas('tags', function ($q) use ($tagName) {
                $q->where('name', $tagName);
            });
        }

        $posts = $query->latest()->get();
        return view('posts.index', compact('posts'));
    }
    public function show($id)
    {
        $post = Post::with('comments', 'tags')->findOrFail($id);
        return view('posts.show', compact('post'));
    }
}
