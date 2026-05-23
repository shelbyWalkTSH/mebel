@extends('admin.layouts.app')

@section('content')
<h1>Редактировать статью: {{ $article->title }}</h1>

<form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Заголовок</label>
        <input type="text" name="title" class="form-control" value="{{ $article->title }}" required>
    </div>

    <div class="mb-3">
        <label>Краткое описание</label>
        <textarea name="excerpt" class="form-control" rows="2">{{ $article->excerpt }}</textarea>
    </div>

    <div class="mb-3">
        <label>Полное содержание</label>
        <textarea name="content" class="form-control" rows="10" required>{{ $article->content }}</textarea>
    </div>

    <div class="mb-3">
        <label>Изображение</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        @if($article->image)
            <img src="{{ asset('storage/' . $article->image) }}" width="100" class="mt-2">
        @endif
    </div>

    <div class="form-check mb-3">
        <input type="checkbox" name="is_active" value="1" class="form-check-input" {{ $article->is_active ? 'checked' : '' }}>
        <label class="form-check-label">Опубликовать</label>
    </div>

    <button type="submit" class="btn btn-primary">Сохранить</button>
</form>
@endsection