@extends('layouts.main')

@section('content')
    <main class="blog-post">
        <div class="container">
            <h1 class="edica-page-title" data-aos="fade-up">{{$post->title}}</h1>
            <section class="d-flex justify-content-center align-items-center mb-3" data-aos="fade-up">
                @auth
                    <form action="{{ route('posts.like.store', $post->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="border-0 bg-transparent">
                            @if(auth()->user()->likedPosts->contains($post->id))
                                <i class="fas fa-heart text-danger"></i>
                            @else
                                <i class="far fa-heart text-danger"></i>
                            @endif
                            <span>{{ $post->liked_users_count }}</span>
                        </button>
                    </form>
                @endauth

                @guest
                    <div>
                        <i class="far fa-heart text-danger"></i>
                        <span>{{ $post->liked_users_count }}</span>
                    </div>
                @endguest
            </section>
            <p class="edica-blog-post-meta" data-aos="fade-up" data-aos-delay="200">{{$date->translatedFormat('F')}} {{$date->day}},  {{$date->year}} • {{$date->format('H:i')}} • {{$post->comments->count()}} Коментария</p>
            <section class="blog-post-featured-img" data-aos="fade-up" data-aos-delay="300">
                <img src="{{asset('storage/' . $post->main_image)}}" alt="featured image" class="w-50 d-block mx-auto">
            </section>
            <section class="post-content">
                <div class="row">
                    <div class="col-lg-9 mx-auto" data-aos="fade-up">
                        {!! $post->content !!}
                    </div>
                </div>
            </section>

            <div class="row">
                <div class="col-lg-9 mx-auto">
                    <section class="related-posts">
                        <h2 class="section-title mb-4" data-aos="fade-up">Схожие посты</h2>
                        @if($relatedPosts->isNotEmpty())
                            <div class="row">
                                @foreach($relatedPosts as $related)
                                    <div class="col-md-4" data-aos="fade-right" data-aos-delay="100">
                                        <a href="{{ route('posts.show', $related->id) }}">
                                            <img src="{{ asset('storage/' . $related->main_image) }}"
                                                 alt="{{ $related->title }}"
                                                 class="post-thumbnail img-fluid">
                                            <p class="post-category">
                                                {{ $related->category->title ?? 'Без категории' }}
                                            </p>
                                            <h5 class="post-title">{{ $related->title }}</h5>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="col-md-4" data-aos="fade-left">Нет схожих постов в этой категории</div>
                        @endif
                    </section>
                </div>
            </div>
            <section class="comment-list">
                <h2 class="section-title mb-5" data-aos="fade-up">Комментарий ({{$post->comments->count()}}) </h2>
                @foreach($post->comments as $comment)
                <div class="comment-text">
                    <span class="username">
                        <div>
                           <h5>{{$comment->user->name}}</h5>
                        </div>
                      <span class="text-muted float-right">{{  $comment->dateAsCarbon->diffForHumans()  }}</span>
                    </span>
                    {{ $comment->message }}
                </div>
                @endforeach
            </section>
            @auth()
                    <section class="comment-section">
                        <h2 class="section-title mb-5" data-aos="fade-up">Отправить комментарии</h2>
                        <form action="{{route('posts.comments.store', $post->id)}}" method="post">
                            @csrf
                            <div class="row">
                                <div class="form-group col-12" data-aos="fade-up">
                                    <label for="comment" class="sr-only">Comment</label>
                                    <textarea name="message" id="comment" class="form-control" placeholder="Напишите комментарий" rows="10"></textarea>
                                </div>
                                <input type="hidden" name="post_id" value="{{ $post->id }}">
                            </div>
                            <div class="row">
                                <div class="col-12" data-aos="fade-up">
                                    <input type="submit" value="Добавить" class="btn btn-warning">
                                </div>
                            </div>
                        </form>
                    </section>
            @endauth
                </div>
            </div>
        </div>
    </main>
@endsection
