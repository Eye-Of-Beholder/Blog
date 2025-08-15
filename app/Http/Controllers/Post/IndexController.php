<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function __invoke()
    {
        $posts = Post::paginate(6);
        $randomCategories = Category::get()->random(4);
        $randomPosts = Post::get()->random(4);
        $likedPosts = Post::withCount('likedUsers')->get();


        return view('post.index', compact('posts', 'randomPosts', 'likedPosts', 'randomCategories'));
    }
}
