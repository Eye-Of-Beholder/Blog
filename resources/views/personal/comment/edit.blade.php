@extends('personal.layouts.main')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Комментарии</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item active">Главная</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>


    <form action="{{route('personal.comment.update', $comment->id)}}" method="post" class="col-4">
        <div class="container">
            <form action="{{ route('personal.comment.update', $comment->id) }}" method="post">
                @csrf
                @method('PATCH')
                <div class="form-group">
                    <label>Комментарий</label>
                    <textarea name="message" cols="30" rows="5" class="form-control">{{ $comment->message }}</textarea>
                    @error('message')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <input type="submit" class="btn btn-primary" value="Обновить">
            </form>
        </div>
    </form>
        <!-- ./col -->
    </div>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->
@endsection
