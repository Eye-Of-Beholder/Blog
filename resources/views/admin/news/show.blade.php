@extends('admin.layouts.main')
@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">{{ $news->title }}</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Новости</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover text-nowrap">
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Название</th>
                                    <th>Описание</th>
                                    <th>Подробнее</th>
                                    <th>Изображение</th>
                                    <th>Действие</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>{{ $news->id }}</td>
                                    <td>{{ $news->title }}</td>
                                    <td>{{ $news->description }}</td>
                                    <td>{{ $news->details }}</td>
                                    <td>
                                        @if($news->image)
                                            <img src="{{ asset('storage/'.$news->image) }}" width="100" alt="{{ $news->title }}">
                                        @else
                                            <span class="text-muted">Нет изображения</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a class="text-success" href="{{route('admin.news.edit',$news->id)}}"><i class="far fas fa-pen"></i></a></td>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
@endsection
