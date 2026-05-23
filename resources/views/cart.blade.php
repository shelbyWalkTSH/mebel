@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Корзина</h1>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    @if(empty($cart))
        <div class="alert alert-info">
            Корзина пуста. <a href="{{ route('catalog') }}">Перейти в каталог</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Товар</th>
                        <th>Цена</th>
                        <th>Количество</th>
                        <th>Сумма</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0 @endphp
                    @foreach($cart as $id => $item)
                        @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal @endphp
                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td>{{ number_format($item['price'], 0) }} ₸</td>
                            <td>
                                <form action="{{ route('cart.update', $id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" style="width: 70px;">
                                    <button type="submit" class="btn btn-sm btn-secondary">Обновить</button>
                                </form>
                            </td>
                            <td>{{ number_format($subtotal, 0) }} ₸</td>
                            <td>
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    <tr class="table-active">
                        <td colspan="3"><strong>Итого:</strong></td>
                        <td colspan="2"><strong>{{ number_format($total, 0) }} ₸</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-between">
            <a href="{{ route('catalog') }}" class="btn btn-secondary">Продолжить покупки</a>
            <div>
                <form action="{{ route('cart.clear') }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Очистить корзину</button>
                </form>
                <a href="{{ route('checkout') }}" class="btn btn-success">Оформить заказ</a>
            </div>
        </div>
    @endif
</div>
@endsection