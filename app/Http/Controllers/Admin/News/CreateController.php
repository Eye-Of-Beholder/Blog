<?php

namespace App\Http\Controllers\Admin\News;

use App\Http\Controllers\Controller;

class CreateController extends Controller
{
    public function __invoke()
    {
        return view('admin.news.create');
    }
}
