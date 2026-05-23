@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Хлебные крошки -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('articles.index') }}">Статьи</a></li>
                    <li class="breadcrumb-item active">{{ $article->title }}</li>
                </ol>
            </nav>
            
            <!-- Заголовок -->
            <h1 class="mb-3">{{ $article->title }}</h1>
            
            <!-- Мета-информация -->
            <div class="text-muted mb-4">
                <small>📅 {{ $article->created_at ? $article->created_at->format('d.m.Y') : 'Дата не указана' }}</small>
                @if($article->views)
                    <small class="ms-3">👁️ {{ $article->views }} просмотров</small>
                @endif
            </div>
            
            <!-- Изображение -->
            @if($article->image)
                <img src="{{ asset('storage/' . $article->image) }}" 
                     class="img-fluid rounded mb-4 w-100" 
                     alt="{{ $article->title }}"
                     style="max-height: 400px; object-fit: cover;">
            @endif
            
            <!-- Содержание статьи -->
            <div class="article-content">
                {!! nl2br(e($article->content)) !!}
            </div>
            
            <!-- Кнопка назад -->
            <div class="mt-5 pt-3">
                <a href="{{ route('articles.index') }}" class="btn btn-secondary">
                    ← Все статьи
                </a>
            </div>
        </div>
    </div>
    
    <!-- Похожие статьи -->
    @if(isset($related) && $related->count() > 0)
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4">Читайте также</h3>
        </div>
        @foreach($related as $item)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" 
                             class="card-img-top" 
                             style="height: 150px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <small class="text-muted">{{ $item->created_at ? $item->created_at->format('d.m.Y') : '' }}</small>
                        <h6 class="mt-2">{{ $item->title }}</h6>
                        <a href="{{ route('articles.show', $item->slug) }}" class="btn btn-sm btn-outline-primary mt-2">
                            Читать
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    @endif
</div>

<style>
    .article-content {
        font-size: 1.1rem;
        line-height: 1.8;
    }
    .article-content p {
        margin-bottom: 1.5rem;
    }
</style>
@endsection