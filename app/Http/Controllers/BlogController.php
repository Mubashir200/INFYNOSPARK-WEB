<?php

namespace App\Http\Controllers;

use App\Repositories\BlogRepository;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $posts = BlogRepository::all();
        return view('pages.blog.index', compact('posts'));
    }

    public function show($id)
    {
        $post = BlogRepository::find((int)$id);
        if (!$post) {
            abort(404, 'Blog article not found');
        }
        $allPosts = BlogRepository::all();
        $relatedPosts = array_filter($allPosts, fn($p) => $p['id'] !== (int)$id);
        return view('pages.blog.show', compact('post', 'relatedPosts'));
    }
}
