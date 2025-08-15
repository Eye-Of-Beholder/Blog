<?php

namespace App\Http\Controllers\Admin\News;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\News\UpdateRequest;
use App\Http\Requests\Admin\News\StoreRequest;
use App\Models\Category;
use App\Models\News;
use Illuminate\Support\Facades\Storage;

class UpdateController extends Controller
{
    public function __invoke(UpdateRequest $request, News $news)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($request->hasFile('image')) {
                // Удаляем старое изображение, если оно существует
                if ($news->image) {
                    Storage::disk('public')->delete($news->image);
                }

                // Сохраняем новое изображение
                $data['image'] = $request->file('image')->store('news', 'public');
            }
        }

        $news->update($data);
        return redirect()->route('admin.news.show', $news);
    }
}
