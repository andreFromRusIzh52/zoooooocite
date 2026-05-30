@extends('layouts.app')

@section('content')
<section class="py-5">
    <div class="container">
        <h1 class="section-title fs-2 mb-4">Статьи</h1>

        <div class="row mt-4 g-4">
            @forelse($articles as $article)
                <div class="col-md-6 col-lg-4">
                    <div class="card product-card h-100">
                        @if($article->image)
                            <img src="{{ $article->image }}" class="card-img-top" alt="{{ $article->title }}">
                        @else
                            <div class="bg-pet-light d-flex align-items-center justify-content-center" style="height:200px">
                                <i class="bi bi-journal-text text-pet" style="font-size:3rem"></i>
                            </div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ Str::limit($article->title, 50) }}</h5>
                            <p class="text-muted small">{{ $article->created_at->format('d.m.Y') }}</p>
                            <p class="card-text text-muted">{{ Str::limit(strip_tags($article->content), 120) }}</p>

                            @if($article->tags->count() > 0)
                                <div class="mt-auto mb-2">
                                    @foreach($article->tags as $tag)
                                        <span class="badge bg-light text-dark border me-1">{{ $tag->name }}</span>
                                    @endforeach
                                </div>
                            @endif

                            <a href="{{ route('article.show', $article->slug) }}" class="btn btn-pet mt-auto">Читать</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">
                    <i class="bi bi-journal-text" style="font-size:3rem"></i>
                    <p class="mt-3">Статей пока нет</p>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $articles->links() }}
        </div>
    </div>
</section>
@endsection