@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1 class="my-4">Каталог товаров</h1>
        </div>
    </div>

    <div class="row">
        <!-- Боковая панель с фильтрами -->
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Фильтры</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('catalog') }}">
                        <!-- Поиск -->
                        <div class="mb-3">
                            <label class="form-label">Поиск</label>
                            <input type="text" name="search" class="form-control" placeholder="Название товара" value="{{ request('search') }}">
                        </div>

                        <!-- Категория -->
                        <div class="mb-3">
                            <label class="form-label">Категория</label>
                            <select name="category" class="form-select">
                                <option value="">Все категории</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Цена от -->
                        <div class="mb-3">
                            <label class="form-label">Цена от</label>
                            <input type="number" name="price_from" class="form-control" placeholder="0" value="{{ request('price_from') }}">
                        </div>

                        <!-- Цена до -->
                        <div class="mb-3">
                            <label class="form-label">Цена до</label>
                            <input type="number" name="price_to" class="form-control" placeholder="1000000" value="{{ request('price_to') }}">
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-2">Применить</button>
                        <a href="{{ route('catalog') }}" class="btn btn-secondary w-100">Сбросить</a>
                    </form>
                </div>
            </div>
        </div>

        <!-- Товары -->
        <div class="col-md-9">
            <!-- Сортировка -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    Найдено: {{ $products->total() }} товаров
                </div>
                <div>
                    <form method="GET" action="{{ route('catalog') }}" id="sort-form">
                        <!-- Сохраняем текущие фильтры -->
                        @foreach(request()->except('sort') as $key => $value)
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endforeach
                        
                        <select name="sort" class="form-select" onchange="document.getElementById('sort-form').submit()">
                            <option value="">Сортировка</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Цена: по возрастанию</option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Цена: по убыванию</option>
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Сначала новинки</option>
                            <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Сначала популярные</option>
                        </select>
                    </form>
                </div>
            </div>

            <div class="row">
                @forelse($products as $product)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <img src="/images/products/{{ $product->slug }}.jpg" 
                                 class="card-img-top" 
                                 alt="{{ $product->name }}" 
                                 style="height: 200px; object-fit: cover;"
                                 onerror="this.src='/images/products/default.jpg'">
                            
                            <div class="card-body">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text text-muted small">{{ Str::limit($product->description, 60) }}</p>
                                
                                @if($product->old_price)
                                    <p class="card-text">
                                        <span class="text-muted text-decoration-line-through">{{ number_format($product->old_price, 0) }} ₸</span>
                                        <span class="fw-bold text-danger ms-2">{{ number_format($product->price, 0) }} ₸</span>
                                    </p>
                                @else
                                    <p class="card-text fw-bold text-success">{{ number_format($product->price, 0) }} ₸</p>
                                @endif
                                
                                @if($product->is_hit)
                                    <span class="badge bg-warning text-dark">Хит</span>
                                @endif
                                @if($product->is_new)
                                    <span class="badge bg-info">Новинка</span>
                                @endif
                            </div>
                            
                            <div class="card-footer bg-white border-0 pb-3">
                                <a href="{{ route('product.show', $product->slug) }}" class="btn btn-outline-primary w-100">Подробнее</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            Товаров не найдено.
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="row mt-4">
                <div class="col-12 d-flex justify-content-center">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection