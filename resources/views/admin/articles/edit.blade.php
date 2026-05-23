@extends('admin.layouts.app')

@section('content')
<h1>Редактировать статью: {{ $article->title }}</h1>

<form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="title" class="form-label">Заголовок <span class="text-danger">*</span></label>
        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $article->title) }}" required>
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="excerpt" class="form-label">Краткое описание (для списка)</label>
        <textarea name="excerpt" id="excerpt" class="form-control @error('excerpt') is-invalid @enderror" rows="2">{{ old('excerpt', $article->excerpt) }}</textarea>
        @error('excerpt') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <small class="text-muted">Отображается в списке статей.</small>
    </div>

    <div class="mb-3">
        <label for="content" class="form-label">Полное содержание <span class="text-danger">*</span></label>
        <textarea name="content" id="content" class="form-control @error('content') is-invalid @enderror" rows="12" required>{{ old('content', $article->content) }}</textarea>
        @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="image" class="form-label">Изображение</label>
        <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if($article->image)
            <div class="mt-2">
                <img src="{{ asset('storage/' . $article->image) }}" width="100" class="img-thumbnail">
                <small class="text-muted d-block">Текущее изображение</small>
            </div>
        @endif
        <small class="text-muted">Оставьте пустым, чтобы сохранить текущее изображение.</small>
    </div>

    <div class="form-check mb-3">
        <input type="checkbox" name="is_active" id="is_active" value="1" class="form-check-input" {{ old('is_active', $article->is_active) ? 'checked' : '' }}>
        <label class="form-check-label" for="is_active">Опубликовано</label>
    </div>

    <button type="submit" class="btn btn-primary">Сохранить изменения</button>
    <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">Отмена</a>
</form>
@endsection