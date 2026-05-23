@extends('admin.layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Управление статьями</h1>
    <a href="{{ route('admin.articles.create') }}" class="btn btn-primary">+ Добавить статью</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Изображение</th>
                <th>Название</th>
                <th>Статус</th>
                <th>Просмотры</th>
                <th>Дата создания</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse($articles as $article)
                <tr>
                    <td>{{ $article->id }}</td>
                    <td>
                        @if($article->image)
                            <img src="{{ asset('storage/' . $article->image) }}" width="50" height="50" style="object-fit: cover;">
                        @else
                            <div class="bg-secondary" style="width:50px;height:50px;"></div>
                        @endif
                    </td>
                    <td>{{ $article->title }}</td>
                    <td>
                        @if($article->is_active)
                            <span class="badge bg-success">Опубликована</span>
                        @else
                            <span class="badge bg-secondary">Скрыта</span>
                        @endif
                    </td>
                    <td>{{ $article->views ?? 0 }}</td>
                    <td>{{ $article->created_at ? $article->created_at->format('d.m.Y H:i') : '—' }}</td>
                    <td>
                        <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-sm btn-primary">Ред.</a>
                        <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить статью?')">Уд.</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Статей пока нет</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $articles->links() }}
</div>
@endsection