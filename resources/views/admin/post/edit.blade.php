@extends('admin.layouts.main')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Редактирование постов</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Редактирование Постов</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
            </div>
            <form action="{{ route('admin.post.update', $post->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <div class="form-group w-25">
                    <label>Название</label>
                    <input type="text" class="form-control" name="title" placeholder="Название"
                           value="{{ old('title', $post->title) }}">
                    @error('title')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Контент</label>
                    <textarea id="summernote" name="content">{{ old('content', $post->content) }}</textarea>
                    @error('content')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Добавить превью</label>
                    <div class="w-25 mb-2">
                        @if($post->preview_image)
                            <img src="{{ Storage::url($post->preview_image) }}" alt="preview_image" class="img-thumbnail w-100">
                        @else
                            <div class="bg-light p-3 text-center">Изображение отсутствует</div>
                        @endif
                    </div>
                    <div class="input-group">
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="previewImageInput" name="preview_image">
                            <label class="custom-file-label" for="previewImageInput">
                                {{ $post->preview_image ? basename($post->preview_image) : 'Выберите изображение' }}
                            </label>
                        </div>
                    </div>
                    @error('preview_image')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Добавить главное фото</label>
                    <div class="w-25 mb-2">
                        @if($post->main_image)
                            <img src="{{ Storage::url($post->main_image) }}" alt="main_image" class="img-thumbnail w-100">
                        @else
                            <div class="bg-light p-3 text-center">Изображение отсутствует</div>
                        @endif
                    </div>
                    <div class="input-group">
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="mainImageInput" name="main_image">
                            <label class="custom-file-label" for="mainImageInput">
                                {{ $post->main_image ? basename($post->main_image) : 'Выберите изображение' }}
                            </label>
                        </div>
                    </div>
                    @error('main_image')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group w-50">
                    <label>Выберите категорию</label>
                    <select name="categories_id" class="form-control">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ $category->id == $post->categories_id ? ' selected' : '' }}>
                                {{ $category->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Тэги</label>
                        <select class="select2" name="tag_ids[]" multiple="multiple">
                            @foreach($tags as $tag)
                                <option value="{{ $tag->id }}"
                                    {{ in_array($tag->id, $post->tags->pluck('id')->toArray()) ? 'selected' : '' }}>
                                    {{ $tag->title }}
                                </option>
                            @endforeach

                        </select>
                    </div>
                </div>

                <input type="submit" class="btn btn-primary" value="Обновить">
            </form>
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->
@endsection
