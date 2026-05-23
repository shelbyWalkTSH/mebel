@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <!-- Хлебные крошки -->
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('catalog') }}">Каталог</a></li>
                    <li class="breadcrumb-item active">{{ $product->name }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <!-- Фото товара -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <img src="/images/products/{{ $product->slug }}.jpg" 
                     class="card-img-top" 
                     alt="{{ $product->name }}"
                     onerror="this.src='/images/products/default.jpg'"
                     style="width: 100%; height: 400px; object-fit: cover;">
            </div>
        </div>

        <!-- Информация о товаре -->
        <div class="col-md-6">
            <h1 class="mb-3">{{ $product->name }}</h1>
            
            @if($product->is_hit)
                <span class="badge bg-warning text-dark mb-3">Хит продаж</span>
            @endif
            @if($product->is_new)
                <span class="badge bg-info mb-3">Новинка</span>
            @endif
            @if($product->is_sale)
                <span class="badge bg-danger mb-3">Скидка</span>
            @endif

            <div class="mb-4">
                @if($product->old_price)
                    <span class="text-muted text-decoration-line-through fs-5">{{ number_format($product->old_price, 0) }} ₸</span>
                    <span class="fw-bold text-danger fs-2 ms-2">{{ number_format($product->price, 0) }} ₸</span>
                @else
                    <span class="fw-bold text-success fs-2">{{ number_format($product->price, 0) }} ₸</span>
                @endif
            </div>

            <div class="mb-4">
                <h5>Описание:</h5>
                <p class="text-muted">{{ $product->description }}</p>
            </div>

            <div class="mb-4">
                <h5>Характеристики:</h5>
                <table class="table table-sm">
                    @if($product->type)
                    <tr>
                        <td width="40%"><strong>Тип:</strong></td>
                        <td>{{ $product->type == 'wardrobe' ? 'Шкаф-купе' : 'Гардеробная' }}</td>
                    </tr>
                    @endif
                    @if($product->material)
                    <tr>
                        <td><strong>Материал:</strong></td>
                        <td>{{ $product->material }}</td>
                    </tr>
                    @endif
                    @if($product->color)
                    <tr>
                        <td><strong>Цвет:</strong></td>
                        <td>{{ $product->color }}</td>
                    </tr>
                    @endif
                    @if($product->width)
                    <tr>
                        <td><strong>Ширина:</strong></td>
                        <td>{{ $product->width }} см</td>
                    </tr>
                    @endif
                    @if($product->height)
                    <tr>
                        <td><strong>Высота:</strong></td>
                        <td>{{ $product->height }} см</td>
                    </tr>
                    @endif
                    @if($product->depth)
                    <tr>
                        <td><strong>Глубина:</strong></td>
                        <td>{{ $product->depth }} см</td>
                    </tr>
                    @endif
                    @if($product->doors_count)
                    <tr>
                        <td><strong>Количество дверей:</strong></td>
                        <td>{{ $product->doors_count }}</td>
                    </tr>
                    @endif
                </table>
            </div>

            <!-- Кнопка добавления в корзину -->
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="row g-2 mb-3">
                    <div class="col-4">
                        <input type="number" name="quantity" class="form-control" value="1" min="1">
                    </div>
                    <div class="col-8">
                        <button type="submit" class="btn btn-primary w-100 btn-lg">
                            🛒 Добавить в корзину
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Похожие товары -->
    @isset($related)
        @if($related->count() > 0)
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="mb-4">Похожие товары</h3>
            </div>
            @foreach($related as $item)
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="/images/products/{{ $item->slug }}.jpg" 
                             class="card-img-top" 
                             style="height: 150px; object-fit: cover;"
                             onerror="this.src='/images/products/default.jpg'">
                        <div class="card-body">
                            <h6>{{ $item->name }}</h6>
                            <p class="fw-bold text-success">{{ number_format($item->price, 0) }} ₸</p>
                            <a href="{{ route('product.show', $item->slug) }}" class="btn btn-sm btn-outline-primary w-100">Смотреть</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @endif
    @endisset

    <!-- Блок отзывов -->
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4">Отзывы клиентов</h3>
            
            @if(session('success'))
                <div class="alert alert-success mt-3">{{ session('success') }}</div>
            @endif
            
            <!-- Список отзывов -->
            @forelse($product->reviews as $review)
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <strong>{{ $review->user_name }}</strong>
                                <div class="text-warning">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating) ★ @else ☆ @endif
                                    @endfor
                                </div>
                            </div>
                            <small class="text-muted">{{ $review->created_at->format('d.m.Y') }}</small>
                        </div>
                        <p class="mt-2">{{ $review->content }}</p>
                    </div>
                </div>
            @empty
                <div class="alert alert-info">
                    Пока нет отзывов. Будьте первым, кто оценит этот товар!
                </div>
            @endforelse
            
            <!-- Форма добавления отзыва (только для авторизованных) -->
            @auth
                @php
                    $userReview = $product->allReviews()->where('user_id', Auth::id())->first();
                @endphp
                
                @if(!$userReview)
                    <div class="card mt-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">Оставить отзыв</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('reviews.store', $product) }}" method="POST">
                                @csrf
                                
                                <div class="mb-3">
                                    <label class="form-label">Оценка</label>
                                    <select name="rating" class="form-select" required>
                                        <option value="5">5 - Отлично</option>
                                        <option value="4">4 - Хорошо</option>
                                        <option value="3">3 - Средне</option>
                                        <option value="2">2 - Плохо</option>
                                        <option value="1">1 - Ужасно</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Ваш отзыв</label>
                                    <textarea name="content" class="form-control" rows="4" required placeholder="Расскажите о товаре..."></textarea>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">Отправить отзыв</button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="alert alert-info mt-3">
                        Вы уже оставили отзыв на этот товар. Спасибо!
                    </div>
                @endif
            @else
                <div class="alert alert-warning mt-3">
                    <a href="{{ route('login') }}">Войдите</a>, чтобы оставить отзыв.
                </div>
            @endauth
        </div>
    </div>
</div>
@endsection