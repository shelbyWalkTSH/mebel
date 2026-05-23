

<?php $__env->startSection('content'); ?>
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
                    <form method="GET" action="<?php echo e(route('catalog')); ?>">
                        <!-- Поиск -->
                        <div class="mb-3">
                            <label class="form-label">Поиск</label>
                            <input type="text" name="search" class="form-control" placeholder="Название товара" value="<?php echo e(request('search')); ?>">
                        </div>

                        <!-- Категория -->
                        <div class="mb-3">
                            <label class="form-label">Категория</label>
                            <select name="category" class="form-select">
                                <option value="">Все категории</option>
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($category->slug); ?>" <?php echo e(request('category') == $category->slug ? 'selected' : ''); ?>>
                                        <?php echo e($category->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <!-- Цена от -->
                        <div class="mb-3">
                            <label class="form-label">Цена от</label>
                            <input type="number" name="price_from" class="form-control" placeholder="0" value="<?php echo e(request('price_from')); ?>">
                        </div>

                        <!-- Цена до -->
                        <div class="mb-3">
                            <label class="form-label">Цена до</label>
                            <input type="number" name="price_to" class="form-control" placeholder="1000000" value="<?php echo e(request('price_to')); ?>">
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-2">Применить</button>
                        <a href="<?php echo e(route('catalog')); ?>" class="btn btn-secondary w-100">Сбросить</a>
                    </form>
                </div>
            </div>
        </div>

        <!-- Товары -->
        <div class="col-md-9">
            <!-- Сортировка -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    Найдено: <?php echo e($products->total()); ?> товаров
                </div>
                <div>
                    <form method="GET" action="<?php echo e(route('catalog')); ?>" id="sort-form">
                        <!-- Сохраняем текущие фильтры -->
                        <?php $__currentLoopData = request()->except('sort'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <input type="hidden" name="<?php echo e($key); ?>" value="<?php echo e($value); ?>">
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        
                        <select name="sort" class="form-select" onchange="document.getElementById('sort-form').submit()">
                            <option value="">Сортировка</option>
                            <option value="price_asc" <?php echo e(request('sort') == 'price_asc' ? 'selected' : ''); ?>>Цена: по возрастанию</option>
                            <option value="price_desc" <?php echo e(request('sort') == 'price_desc' ? 'selected' : ''); ?>>Цена: по убыванию</option>
                            <option value="newest" <?php echo e(request('sort') == 'newest' ? 'selected' : ''); ?>>Сначала новинки</option>
                            <option value="popular" <?php echo e(request('sort') == 'popular' ? 'selected' : ''); ?>>Сначала популярные</option>
                        </select>
                    </form>
                </div>
            </div>

            <div class="row">
                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <img src="/images/products/<?php echo e($product->slug); ?>.jpg" 
                                 class="card-img-top" 
                                 alt="<?php echo e($product->name); ?>" 
                                 style="height: 200px; object-fit: cover;"
                                 onerror="this.src='/images/products/default.jpg'">
                            
                            <div class="card-body">
                                <h5 class="card-title"><?php echo e($product->name); ?></h5>
                                <p class="card-text text-muted small"><?php echo e(Str::limit($product->description, 60)); ?></p>
                                
                                <?php if($product->old_price): ?>
                                    <p class="card-text">
                                        <span class="text-muted text-decoration-line-through"><?php echo e(number_format($product->old_price, 0)); ?> ₸</span>
                                        <span class="fw-bold text-danger ms-2"><?php echo e(number_format($product->price, 0)); ?> ₸</span>
                                    </p>
                                <?php else: ?>
                                    <p class="card-text fw-bold text-success"><?php echo e(number_format($product->price, 0)); ?> ₸</p>
                                <?php endif; ?>
                                
                                <?php if($product->is_hit): ?>
                                    <span class="badge bg-warning text-dark">Хит</span>
                                <?php endif; ?>
                                <?php if($product->is_new): ?>
                                    <span class="badge bg-info">Новинка</span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="card-footer bg-white border-0 pb-3">
                                <a href="<?php echo e(route('product.show', $product->slug)); ?>" class="btn btn-outline-primary w-100">Подробнее</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            Товаров не найдено.
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="row mt-4">
                <div class="col-12 d-flex justify-content-center">
                    <?php echo e($products->links()); ?>

                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\localhost\resources\views/catalog.blade.php ENDPATH**/ ?>