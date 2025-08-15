<?php

namespace App\Http\Controllers\Admin\Post;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;

class IndexController extends BaseController
{
    public function __invoke()
    {
        $posts = Post::with('category')->latest()->get();

        $likedPosts = Post::withCount('likedUsers')
            ->having('liked_users_count', '>', 0)
            ->orderBy('liked_users_count', 'DESC')
            ->take(3)
            ->get();

        return view('main.index', compact('posts', 'likedPosts'));
}
}
