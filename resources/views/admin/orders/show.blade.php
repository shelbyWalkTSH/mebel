@extends('admin.layouts.app')

@section('content')
<div class="d-flex justify-content-between">
    <h1>Заказ #{{ $order->order_number }}</h1>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Назад</a>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Информация о заказе</div>
            <div class="card-body">
                <p><strong>Клиент:</strong> {{ $order->user->name ?? 'Гость' }}</p>
                <p><strong>Email:</strong> {{ $order->user->email ?? '-' }}</p>
                <p><strong>Телефон:</strong> {{ $order->phone }}</p>
                <p><strong>Адрес доставки:</strong> {{ $order->delivery_address }}</p>
                <p><strong>Способ оплаты:</strong> {{ $order->payment_method == 'cash' ? 'Наличные' : 'Банковская карта' }}</p>
                <p><strong>Комментарий:</strong> {{ $order->comment ?: 'Нет' }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Статус заказа</div>
            <div class="card-body">
                <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-8">
                            <select name="status" class="form-control">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Ожидает</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>В обработке</option>
                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Отправлен</option>
                                <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Доставлен</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Отменён</option>
                            </select>
                        </div>
                        <div class="col-4">
                            <button type="submit" class="btn btn-primary w-100">Обновить</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">Товары в заказе</div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr><th>Товар</th><th>Кол-во</th><th>Цена</th><th>Сумма</th></tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->product->name ?? 'Товар удалён' }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->price, 0) }} ₸</td>
                                <td>{{ number_format($item->price * $item->quantity, 0) }} ₸</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="3">Итого:</td>
                            <td>{{ number_format($order->total_amount, 0) }} ₸</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection