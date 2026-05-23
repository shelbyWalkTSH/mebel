@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-3">
            <div class="list-group">
                <a href="{{ route('profile.index') }}" class="list-group-item list-group-item-action">Профиль</a>
                <a href="{{ route('profile.orders') }}" class="list-group-item list-group-item-action active">Мои заказы</a>
            </div>
        </div>
        <div class="col-md-9">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">История заказов</h5>
                </div>
                <div class="card-body">
                    @if(isset($orders) && $orders->count() > 0)
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>№ заказа</th>
                                        <th>Дата</th>
                                        <th>Сумма</th>
                                        <th>Статус</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                        <tr>
                                            <td>#{{ $order->order_number }}</td>
                                            <td>{{ $order->created_at->format('d.m.Y') }}</td>
                                            <td>{{ number_format($order->total_amount, 0) }} ₸</td>
                                            <td>
                                                <span class="badge bg-{{ $order->status == 'delivered' ? 'success' : 'warning' }}">
                                                    {{ $order->status }}
                                                </span>
                                             </td>
                                            <td>
                                                <a href="{{ route('profile.order.show', $order) }}" class="btn btn-sm btn-outline-primary">Детали</a>
                                             </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        {{ $orders->links() }}
                    @else
                        <div class="text-center py-5">
                            <p class="text-muted mb-3">У вас пока нет заказов</p>
                            <a href="{{ route('catalog') }}" class="btn btn-primary">Перейти в каталог</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection