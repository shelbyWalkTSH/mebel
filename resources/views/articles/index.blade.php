@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Полезные статьи</h1>
    
    <div class="row">
        @forelse($articles as $article)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    @if($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}" 
                             class="card-img-top" 
                             alt="{{ $article->title }}"
                             style="height: 200px; object-fit: cover;">
                    @else
                        <img src="https://placehold.co/600x400/333333/ffffff?text=Статья" 
                             class="card-img-top" 
                             alt="Изображение статьи"
                             style="height: 200px; object-fit: cover;">
                    @endif
                    
                    <div class="card-body">
                        <small class="text-muted">
                            📅 {{ $article->created_at ? $article->created_at->format('d.m.Y') : 'Дата не указана' }}
                        </small>
                        <h5 class="card-title mt-2">{{ $article->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($article->excerpt ?? $article->content, 100) }}</p>
                        <a href="{{ route('articles.show', $article->slug) }}" class="btn btn-outline-primary">
                            Читать далее →
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    Статей пока нет. Скоро появятся полезные советы!
                </div>
            </div>
        @endforelse
    </div>
    
    <div class="row mt-4">
        <div class="col-12 d-flex justify-content-center">
            {{ $articles->links() }}
        </div>
    </div>
</div>
@endsection