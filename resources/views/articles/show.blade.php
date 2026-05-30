@extends('layouts.app')

@section('content')
<section class="py-5">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
                <li class="breadcrumb-item"><a href="{{ route('articles') }}">Статьи</a></li>
                <li class="breadcrumb-item active">{{ $article->title }}</li>
            </ol>
        </nav>

        <div class="row mt-4">
            <div class="col-lg-8">
                <article>
                    <h1 class="mb-3">{{ $article->title }}</h1>

                    <p class="text-muted mb-4">
                        <i class="bi bi-calendar3"></i> {{ $article->created_at->format('d.m.Y') }}
                    </p>

                    @if($article->tags->count() > 0)
                        <div class="mb-4">
                            @foreach($article->tags as $tag)
                                <span class="badge bg-light text-dark border me-1">
                                    <i class="bi bi-tag"></i> {{ $tag->name }}
                                </span>
                            @endforeach
                        </div>
                    @endif

                    @if($article->image)
                        <div class="mb-4">
                            <img src="{{ asset($article->image) }}" class="card-img-top rounded-3 shadow-sm" alt="{{ $article->title }}" style="height: 400px; object-fit: cover;">
                        </div>
                    @else
                        <div class="bg-pet-light d-flex align-items-center justify-content-center rounded-3 shadow-sm mb-4" style="height: 400px;">
                            <i class="bi bi-journal-text text-pet" style="font-size: 4rem;"></i>
                        </div>
                    @endif

                    <div class="card border-0 shadow-sm rounded-3 p-4">
                        <div class="article-content">
                            {!! nl2br(e($article->content)) !!}
                        </div>
                    </div>
                </article>
            </div>

            <div class="col-lg-4 mt-4 mt-lg-0">
                @if($otherArticles->count() > 0)
                    <div class="card border-0 shadow-sm rounded-3">
                        <div class="card-header bg-pet text-white">
                            <strong>Другие статьи</strong>
                        </div>
                        <div class="card-body p-0">
                            @foreach($otherArticles as $other)
                                <a href="{{ route('article.show', $other->slug) }}" class="d-flex align-items-center text-decoration-none p-3 border-bottom">
                                    <div class="flex-grow-1">
                                        <strong class="text-dark">{{ $other->title }}</strong>
                                        <br><small class="text-muted">{{ $other->created_at->format('d.m.Y') }}</small>
                                    </div>
                                    <i class="bi bi-chevron-right text-pet"></i>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="mt-3">
                    <a href="{{ route('articles') }}" class="btn btn-pet w-100">
                        <i class="bi bi-arrow-left"></i> Все статьи
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection