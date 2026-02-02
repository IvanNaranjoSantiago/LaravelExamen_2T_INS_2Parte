<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class BlogINSController extends Controller
{
    /**
     * Display a listing of all posts with eager loading of user and comments
     */
    public function index(): View
    {
        $posts = Post::with(['user', 'comments.user'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('blog.index_INS', compact('posts'));
    }

    /**
     * Display a single post with all comments and authors
     */
    public function show(Post $post): View
    {
        $post = Post::with(['user', 'comments.user'])->findOrFail($post->id);

        return view('blog.show_INS', compact('post'));
    }
}
