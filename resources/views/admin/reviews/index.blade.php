@extends('admin.layouts.app')

@section('content')
<h1 class="mb-4">Отзывы</h1>

<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Товар</th>
                <th>Автор</th>
                <th>Оценка</th>
                <th>Отзыв</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reviews as $review)
                <tr>
                    <td>{{ $review->id }}</td>
                    <td>{{ $review->product->name ?? '-' }}</td>
                    <td>{{ $review->user_name ?? $review->user->name ?? '-' }}</td>
                    <td>
                        <div class="text-warning">
                            @for($i=1;$i<=5;$i++)
                                @if($i<=$review->rating) ★ @else ☆ @endif
                            @endfor
                        </div>
                    </td>
                    <td>{{ Str::limit($review->content, 50) }}</td>
                    <td>
                        @if($review->is_approved)
                            <span class="badge bg-success">Опубликован</span>
                        @else
                            <span class="badge bg-warning">На модерации</span>
                        @endif
                    </td>
                    <td>
                        @if(!$review->is_approved)
                            <form action="{{ route('admin.reviews.approve', $review) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">Одобрить</button>
                            </form>
                        @endif
                        <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить?')">Удалить</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $reviews->links() }}
</div>
@endsection