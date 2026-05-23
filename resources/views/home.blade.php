@extends('layouts.app')

@section('content')
<!-- Hero-блок -->
<section class="hero bg-dark text-white py-5">
    <div class="container py-5">
        <div class="text-center">
            <h1 class="display-3 fw-bold">Шкафы-купе и гардеробные</h1>
            <p class="lead mt-3">Современные решения для вашего интерьера</p>
            <a href="{{ route('catalog') }}" class="btn btn-warning btn-lg mt-4 px-5 py-3">Смотреть каталог</a>
        </div>
    </div>
</section>

<!-- Акции/новости -->
<section class="py-5 bg-light" id="promotions">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">🎁 Акции и новости</h2>
        <div class="row">
            @forelse($promotions as $promotion)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0 rounded-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge {{ $promotion->type == 'sale' ? 'bg-danger' : 'bg-primary' }} px-3 py-2 rounded-pill">
                                    {{ $promotion->type == 'sale' ? '🔥 Акция' : '📢 Новость' }}
                                </span>
                                <small class="text-muted">{{ $promotion->created_at->format('d.m.Y') }}</small>
                            </div>
                            <h5 class="card-title fw-bold">{{ $promotion->title }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($promotion->description, 100) }}</p>
                            <a href="#" class="btn btn-outline-primary rounded-pill mt-2">Подробнее →</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>Новостей пока нет</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Преимущества -->
<section class="py-5" id="advantages">
    <div class="container">
        <h2 class="text-center mb-5">Почему выбирают нас</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="text-center p-4 border rounded-3 h-100">
                    <div class="fs-1">🛠️</div>
                    <h4 class="mt-3">Качественные материалы</h4>
                    <p class="text-muted">Используем только проверенные материалы и фурнитуру</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4 border rounded-3 h-100">
                    <div class="fs-1">🚚</div>
                    <h4 class="mt-3">Быстрая доставка</h4>
                    <p class="text-muted">Доставляем и устанавливаем точно в срок</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4 border rounded-3 h-100">
                    <div class="fs-1">💎</div>
                    <h4 class="mt-3">Современный дизайн</h4>
                    <p class="text-muted">Стильные решения под любой интерьер</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Популярные модели -->
<section class="py-5 bg-light" id="popular">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">🔥 Популярные модели</h2>
        <div class="row g-4">
            @forelse($popularProducts as $product)
                <div class="col-md-3 mb-4">
                    <div class="card h-100 border-0 shadow-lg rounded-4 overflow-hidden">
                        <!-- Фото товара -->
                        <div class="position-relative">
                            <img src="/images/products/{{ $product->slug }}.jpg" 
                                 class="card-img-top" 
                                 alt="{{ $product->name }}"
                                 style="height: 220px; object-fit: cover; transition: transform 0.3s;"
                                 onerror="this.src='https://placehold.co/600x400/333333/ffffff?text={{ urlencode($product->name) }}'">
                            @if($product->is_hit)
                                <span class="position-absolute top-0 start-0 bg-danger text-white px-3 py-1 m-2 rounded-3 small fw-bold">
                                    🔥 Хит
                                </span>
                            @endif
                            @if($product->is_sale)
                                <span class="position-absolute top-0 end-0 bg-warning text-dark px-3 py-1 m-2 rounded-3 small fw-bold">
                                    🏷️ Скидка
                                </span>
                            @endif
                        </div>
                        
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold">{{ $product->name }}</h5>
                            <p class="card-text text-muted small">{{ Str::limit($product->description, 50) }}</p>
                            
                            <div class="mb-2">
                                @if($product->old_price)
                                    <span class="text-muted text-decoration-line-through me-2">{{ number_format($product->old_price, 0) }} ₸</span>
                                    <span class="fw-bold text-danger fs-5">{{ number_format($product->price, 0) }} ₸</span>
                                @else
                                    <span class="fw-bold text-success fs-5">{{ number_format($product->price, 0) }} ₸</span>
                                @endif
                            </div>
                            
                            <a href="{{ route('product.show', $product->slug) }}" class="btn btn-outline-dark rounded-pill px-4">
                                Подробнее →
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Популярные модели скоро появятся</p>
                </div>
            @endforelse
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('catalog') }}" class="btn btn-dark btn-lg rounded-pill px-5">
                Смотреть весь каталог
            </a>
        </div>
    </div>
</section>

<!-- Отзывы клиентов -->
<section class="py-5 bg-dark" id="reviews">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold text-white">💬 Отзывы наших клиентов</h2>
        
        @if(isset($reviews) && $reviews->count() > 0)
            <div class="row g-4">
                @foreach($reviews as $review)
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 border-0 shadow-lg rounded-4 text-center p-4 bg-dark bg-gradient" style="background: linear-gradient(145deg, #1a1a2e 0%, #16213e 100%);">
                            <div class="mb-3">
                                <div class="bg-primary bg-opacity-25 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                    <span class="text-white fs-2">{{ substr($review->user_name ?? 'А', 0, 1) }}</span>
                                </div>
                            </div>
                            <p class="card-text fs-5 fst-italic text-light opacity-75">“{{ Str::limit($review->content, 120) }}”</p>
                            <div class="text-warning mb-3">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating) ★ @else ☆ @endif
                                @endfor
                            </div>
                            <h5 class="card-title fw-bold text-white mb-0">{{ $review->user_name }}</h5>
                            <small class="text-white-50">{{ $review->created_at->format('d.m.Y') }}</small>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-5">
                <a href="#" class="btn btn-outline-light rounded-pill px-4">Все отзывы →</a>
            </div>
        @else
            <div class="text-center py-5">
                <p class="text-white-50">Пока нет отзывов. Будьте первым, кто оставит отзыв о нас!</p>
            </div>
        @endif
    </div>
</section>

<!-- Контакты (кратко) -->
<section class="py-5 bg-light" id="contacts">
    <div class="container">
        <h2 class="text-center mb-5">Контакты</h2>
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <p><strong>Телефон:</strong> +7 (700) 000-00-00</p>
                <p><strong>Email:</strong> info@wardrobe.kz</p>
                <p><strong>Адрес:</strong> Алматы, Казахстан</p>
                <a href="tel:+77000000000" class="btn btn-dark btn-lg mt-3">Позвонить</a>
            </div>
        </div>
    </div>
</section>
@endsection