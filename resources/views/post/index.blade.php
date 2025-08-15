@extends('layouts.main')

@section('content')
    <main class="blog">
        <div class="container">
            <h1 class="edica-page-title" data-aos="fade-up">Блог</h1>

            <section class="featured-posts-section">
                <div class="row">
                    @foreach($posts as $post)
                        <div class="col-md-4 fetured-post blog-post" data-aos="fade-right">
                            <div class="blog-post-thumbnail-wrapper">
                                <img src="{{ asset('storage/' . $post->preview_image) }}" alt="{{ $post->title }}">
                            </div>
                            <p class="blog-post-category">
                                {{ $post->category?->title ?? 'Без категории' }}
                            </p>
                            <a href="{{ route('posts.show', $post->id) }}" class="blog-post-permalink">
                                <h6 class="blog-post-title">{{ $post->title }}</h6>
                            </a>
                            <form action="{{ route('posts.like.store', $post->id) }}" method="POST">
                                @csrf
                                <span>{{ $post->liked_users_count }}</span>
                                <button type="submit" class="border-0 bg-transparent">
                                    @auth
                                        @if(auth()->user()->likedPosts->contains($post->id))
                                            <i class="fas fa-heart text-danger"></i>
                                        @else
                                            <i class="far fa-heart text-danger"></i>
                                        @endif
                                    @else
                                        <i class="far fa-heart text-danger"></i>
                                    @endauth
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </section>

            <div class="row">
                <div class="col-md-8">
                    <section>
                        <div class="row blog-post-row">
                            @foreach($randomPosts as $post)
                                <div class="col-md-6 blog-post" data-aos="fade-up">
                                    <div class="blog-post-thumbnail-wrapper">
                                        <img src="{{ asset('storage/' . $post->preview_image) }}" alt="{{ $post->title }}">
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <p class="blog-post-category">
                                            {{ $post->category?->title ?? 'Без категории' }}
                                        </p>
                                        @auth
                                            <form action="{{ route('posts.like.store', $post->id) }}" method="POST" class="d-flex align-items-center">
                                                @csrf
                                                <button type="submit" class="border-0 bg-transparent p-0 me-1">
                                                    @if(auth()->user()->likedPosts->contains($post->id))
                                                        <i class="fas fa-heart text-danger"></i>
                                                    @else
                                                        <i class="far fa-heart text-danger"></i>
                                                    @endif
                                                </button>
                                                <span>{{ $post->liked_users_count }}</span>
                                            </form>
                                        @endauth

                                        @guest
                                            <div class="d-flex align-items-center">
                                                <i class="far fa-heart text-danger me-1"></i>
                                                <span>{{ $post->liked_users_count }}</span>
                                            </div>
                                            @endguest
                                            </button>
                                            </form>
                                    </div>
                                    <a href="{{ route('posts.show', $post->id) }}" class="blog-post-permalink">
                                        <h6 class="blog-post-title">{{ $post->title }}</h6>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </section>
                </div>

                <div class="col-md-4 sidebar" data-aos="fade-left">
                    <div class="widget widget-post-carousel">
                        <h5 class="widget-title">Популярные посты</h5>
                        <div class="post-carousel">
                            <div id="carouselId" class="carousel slide" data-ride="carousel">
                                <ol class="carousel-indicators">
                                    @foreach($likedPosts as $key => $post)
                                        <li data-target="#carouselId" data-slide-to="{{ $key }}" class="{{ $key === 0 ? 'active' : '' }}"></li>
                                    @endforeach
                                </ol>
                                <div class="carousel-inner" role="listbox">
                                    @foreach($likedPosts as $key => $post)
                                        <figure class="carousel-item {{ $key === 0 ? 'active' : '' }}">
                                            <img src="{{ asset('storage/' . $post->preview_image) }}" alt="{{ $post->title }}">
                                            <figcaption class="post-title">
                                                <a href="{{ route('posts.show', $post->id) }}">
                                                    {{ $post->title }}
                                                </a>
                                            </figcaption>
                                        </figure>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    {{--                    <div class="widget widget-post-list">--}}
                    {{--                        <h5 class="widget-title">Список постов</h5>--}}
                    {{--                        <ul class="post-list">--}}
                    {{--                            @foreach($likedPosts->take(4) as $post)--}}
                    {{--                                <li class="post">--}}
                    {{--                                    <a href="{{ route('posts.show', $post->id) }}" class="post-permalink media">--}}
                    {{--                                        <img src="{{ asset('storage/' . $post->preview_image) }}" alt="{{ $post->title }}">--}}
                    {{--                                        <div class="media-body">--}}
                    {{--                                            <h6 class="post-title">{{ $post->title }}</h6>--}}
                    {{--                                        </div>--}}
                    {{--                                    </a>--}}
                    {{--                                </li>--}}
                    {{--                            @endforeach--}}
                    {{--                        </ul>--}}
                    {{--                    </div>--}}

                    <div class="widget">
                        <h5 class="widget-title">Категории</h5>
                        @foreach($randomCategories as $category)
                            <div class="blog-category-item mb-3">
                                <img src="{{ asset('storage/' .   $post->preview_image) }}" alt="{{ $category->title }}" class="w-100">
                                <p class="blog-post-category mb-0">
                                    {{ $category->title }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
