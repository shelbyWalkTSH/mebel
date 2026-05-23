

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Хлебные крошки -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('articles.index')); ?>">Статьи</a></li>
                    <li class="breadcrumb-item active"><?php echo e($article->title); ?></li>
                </ol>
            </nav>
            
            <!-- Заголовок -->
            <h1 class="mb-3"><?php echo e($article->title); ?></h1>
            
            <!-- Мета-информация -->
            <div class="text-muted mb-4">
                <small>📅 <?php echo e($article->created_at ? $article->created_at->format('d.m.Y') : 'Дата не указана'); ?></small>
                <?php if($article->views): ?>
                    <small class="ms-3">👁️ <?php echo e($article->views); ?> просмотров</small>
                <?php endif; ?>
            </div>
            
            <!-- Изображение -->
            <?php if($article->image): ?>
                <img src="<?php echo e(asset('storage/' . $article->image)); ?>" 
                     class="img-fluid rounded mb-4 w-100" 
                     alt="<?php echo e($article->title); ?>"
                     style="max-height: 400px; object-fit: cover;">
            <?php endif; ?>
            
            <!-- Содержание статьи -->
            <div class="article-content">
                <?php echo nl2br(e($article->content)); ?>

            </div>
            
            <!-- Кнопка назад -->
            <div class="mt-5 pt-3">
                <a href="<?php echo e(route('articles.index')); ?>" class="btn btn-secondary">
                    ← Все статьи
                </a>
            </div>
        </div>
    </div>
    
    <!-- Похожие статьи -->
    <?php if(isset($related) && $related->count() > 0): ?>
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4">Читайте также</h3>
        </div>
        <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <?php if($item->image): ?>
                        <img src="<?php echo e(asset('storage/' . $item->image)); ?>" 
                             class="card-img-top" 
                             style="height: 150px; object-fit: cover;">
                    <?php endif; ?>
                    <div class="card-body">
                        <small class="text-muted"><?php echo e($item->created_at ? $item->created_at->format('d.m.Y') : ''); ?></small>
                        <h6 class="mt-2"><?php echo e($item->title); ?></h6>
                        <a href="<?php echo e(route('articles.show', $item->slug)); ?>" class="btn btn-sm btn-outline-primary mt-2">
                            Читать
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>
</div>

<style>
    .article-content {
        font-size: 1.1rem;
        line-height: 1.8;
    }
    .article-content p {
        margin-bottom: 1.5rem;
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\localhost\resources\views/articles/show.blade.php ENDPATH**/ ?>