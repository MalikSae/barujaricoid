<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;

class BlogController extends Controller
{
    public function index()
    {
        $posts = Post::published()->latest('published_at')->paginate(9);
        return view('blog.index', compact('posts'));
    }

    public function category(Category $category)
    {
        $posts = $category->posts()->published()->latest('published_at')->paginate(9);
        return view('blog.index', compact('posts', 'category'));
    }

    public function show(Post $post)
    {
        abort_if(
            !auth()->check() && ($post->status !== 'published' || $post->published_at > now()),
            404
        );

        $relatedPosts = Post::published()
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->limit(3)
            ->get();

        return view('blog.show', compact('post', 'relatedPosts'));
    }
}
