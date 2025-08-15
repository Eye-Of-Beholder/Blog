@extends('admin.layouts.main')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Редактирование</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Редактирование новостей</li>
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
            <form action="{{route('admin.news.update', $news->id)}}" method="post" class="col-4" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <div class="form-group">
                    <label>Название</label>
                    <input type="text" class="form-control" name="title"  placeholder="Название"
                    value="{{old('title',$news->title)}}" required>
                    @error('title')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Описание</label>
                    <textarea type="text" class="form-control" name="description" placeholder="Описание"
                              required>{{old('description',$news->description)}}</textarea>
                    @error('description')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Изображение</label>
                    @if($news->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/'.$news->image) }}" width="100" class="img-thumbnail">
                        </div>
                    @endif
                    <input type="file" class="form-control-file @error('image') is-invalid @enderror" name="image">
                    @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Подробное описание</label>
                    <textarea class="form-control @error('details') is-invalid @enderror"
                              name="details" rows="5" required>{{ old('details', $news->details) }}</textarea>
                    @error('details')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary mb-3">Обновить</button>

            </form>
        </div>
    </section>
</div>
@endsection
