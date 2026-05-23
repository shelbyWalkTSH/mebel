<!doctype html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name', 'Wardrobe Shop')); ?></title>

    <!-- Scripts -->
    <script src="<?php echo e(asset('js/app.js')); ?>" defer></script>

    <!-- Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Styles -->
    <link href="<?php echo e(asset('css/app.css')); ?>" rel="stylesheet">
    
    <style>
        /* Стили для футера */
        footer .form-control::placeholder {
            color: #6c757d;
        }
        footer .form-control:focus {
            background-color: #343a40;
            border-color: #0d6efd;
            color: white;
            box-shadow: none;
        }
        footer .form-control {
            background-color: #2b3035;
            border-color: #495057;
            color: white;
        }
        /* Прилипание футера */
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main {
            flex: 1;
        }
        footer {
            margin-top: auto;
        }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="<?php echo e(url('/')); ?>">
                    <?php echo e(config('app.name', 'Wardrobe Shop')); ?>

                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="<?php echo e(__('Toggle navigation')); ?>">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('catalog')); ?>">Каталог</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('articles.index')); ?>">Статьи</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('about')); ?>">О компании</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('contacts')); ?>">Контакты</a>
                        </li>
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Корзина -->
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('cart.index')); ?>">
                                🛒 Корзина
                                <?php
                                    $cart = session()->get('cart', []);
                                    $cartCount = array_sum(array_column($cart, 'quantity'));
                                ?>
                                <?php if($cartCount > 0): ?>
                                    <span class="badge bg-danger rounded-pill"><?php echo e($cartCount); ?></span>
                                <?php endif; ?>
                            </a>
                        </li>

                        <!-- Админ-панель (только для администраторов) -->
                        <?php if(auth()->guard()->check()): ?>
                            <?php if(Auth::user()->isAdmin()): ?>
                                <li class="nav-item">
                                    <a class="nav-link text-danger fw-bold" href="<?php echo e(route('admin.dashboard')); ?>">
                                        ⚡ Админ-панель
                                    </a>
                                </li>
                            <?php endif; ?>
                        <?php endif; ?>

                        <!-- Authentication Links -->
                        <?php if(auth()->guard()->guest()): ?>
                            <?php if(Route::has('login')): ?>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo e(route('login')); ?>"><?php echo e(__('Вход')); ?></a>
                                </li>
                            <?php endif; ?>

                            <?php if(Route::has('register')): ?>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo e(route('register')); ?>"><?php echo e(__('Регистрация')); ?></a>
                                </li>
                            <?php endif; ?>
                        <?php else: ?>
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    <?php echo e(Auth::user()->name); ?>

                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="<?php echo e(route('profile.index')); ?>">Личный кабинет</a>
                                    <a class="dropdown-item" href="<?php echo e(route('profile.orders')); ?>">Мои заказы</a>
                                    <hr class="dropdown-divider">
                                    <a class="dropdown-item" href="<?php echo e(route('logout')); ?>"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        <?php echo e(__('Выход')); ?>

                                    </a>

                                    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
                                        <?php echo csrf_field(); ?>
                                    </form>
                                </div>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    <!-- Footer с формой подписки -->
    <footer class="bg-dark py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="text-white mb-3">О нас</h5>
                    <p class="text-white-50">Профессиональные шкафы-купе и гардеробные системы на заказ.</p>
                    <p class="text-white-50 mt-3">Изготовим под любой размер и дизайн.</p>
                </div>
                
                <div class="col-md-4 mb-4">
                    <h5 class="text-white mb-3">Контакты</h5>
                    <p class="text-white-50 mb-2">📞 +7 (700) 000-00-00</p>
                    <p class="text-white-50 mb-2">✉️ info@wardrobe.kz</p>
                    <p class="text-white-50 mb-2">📍 Алматы, Казахстан</p>
                </div>
                
                <div class="col-md-4 mb-4">
                    <h5 class="text-white mb-3">Подпишитесь на новости</h5>
                    <p class="text-white-50 mb-3">Будьте в курсе акций и новинок</p>
                    
                    <?php if(session('subscribe_success')): ?>
                        <div class="alert alert-success bg-success text-white border-0 py-2">
                            <?php echo e(session('subscribe_success')); ?>

                        </div>
                    <?php endif; ?>
                    
                    <?php if($errors->has('email')): ?>
                        <div class="alert alert-danger bg-danger text-white border-0 py-2">
                            <?php echo e($errors->first('email')); ?>

                        </div>
                    <?php endif; ?>
                    
                    <form action="<?php echo e(route('subscribe.store')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="input-group">
                            <input type="email" name="email" class="form-control" 
                                   placeholder="Ваш email" required>
                            <button class="btn btn-primary" type="submit">Подписаться</button>
                        </div>
                        <small class="text-white-50 mt-2 d-block">✉️ Мы не спамим. Только полезные новости!</small>
                    </form>
                </div>
            </div>
            
            <hr class="mt-4 border-secondary">
            
            <div class="text-center">
                <small class="text-white-50">© <?php echo e(date('Y')); ?> Wardrobe Shop. Все права защищены.</small>
            </div>
        </div>
    </footer>
</body>
</html><?php /**PATH C:\OSPanel\domains\localhost\resources\views/layouts/app.blade.php ENDPATH**/ ?>