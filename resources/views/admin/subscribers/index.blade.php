@extends('admin.layouts.app')

@section('content')
<h1 class="mb-4">Подписчики ({{ $subscribers->total() }})</h1>

<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr><th>ID</th><th>Email</th><th>Статус</th><th>Дата подписки</th><th></th></tr>
        </thead>
        <tbody>
            @foreach($subscribers as $subscriber)
            <tr>
                <td>{{ $subscriber->id }}</td>
                <td>{{ $subscriber->email }}</td>
                <td>@if($subscriber->is_active)<span class="badge bg-success">Активен</span>@else<span class="badge bg-secondary">Отписан</span>@endif</td>
                <td>{{ $subscriber->created_at->format('d.m.Y H:i') }}</td>
                <td>
                    <form action="{{ route('admin.subscribers.destroy', $subscriber) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить?')">Удалить</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $subscribers->links() }}
</div>
@endsection