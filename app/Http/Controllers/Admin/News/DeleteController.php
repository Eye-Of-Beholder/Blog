<?php

namespace App\Http\Controllers\Admin\News;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Category\UpdateRequest;
use App\Models\Category;
use App\Models\News;

class DeleteController extends Controller
{
    public function __invoke(News $news)
    {
        $news->delete();
        return redirect()->route('admin.news.index');
    }
}
