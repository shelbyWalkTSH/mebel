@extends('admin.layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Товары</h1>
    <a href="{{ route('products.create') }}" class="btn btn-primary">+ Добавить товар</a>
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
                <th>Категория</th>
                <th>Цена</th>
                <th>Хит</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>
                        @if($product->image)
                            <img src="{{ $product->image }}" width="50" height="50" style="object-fit: cover;">
                        @else
                            <div class="bg-secondary" style="width:50px;height:50px;"></div>
                        @endif
                    </td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name ?? '-' }}</td>
                    <td>{{ number_format($product->price, 0) }} ₸</td>
                    <td>
                        <form action="{{ route('admin.products.toggle-hit', $product) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $product->is_hit ? 'btn-warning' : 'btn-secondary' }}">
                                {{ $product->is_hit ? '★ Хит' : '☆' }}
                            </button>
                        </form>
                    </td>
                    <td>
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-primary">Ред.</a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить?')">Уд.</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $products->links() }}
</div>
@endsection