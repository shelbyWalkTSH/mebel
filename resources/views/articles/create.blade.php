@extends('admin.layouts.app')

@section('content')
<h1>Добавить статью</h1>

<form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Заголовок</label>
        <input type="text" name="title" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Краткое описание (для списка)</label>
        <textarea name="excerpt" class="form-control" rows="2"></textarea>
    </div>

    <div class="mb-3">
        <label>Полное содержание</label>
        <textarea name="content" class="form-control" rows="10" required></textarea>
    </div>

    <div class="mb-3">
        <label>Изображение</label>
        <input type="file" name="image" class="form-control" accept="image/*">
    </div>

    <div class="form-check mb-3">
        <input type="checkbox" name="is_active" value="1" class="form-check-input" checked>
        <label class="form-check-label">Опубликовать</label>
    </div>

    <button type="submit" class="btn btn-primary">Сохранить</button>
</form>
@endsection