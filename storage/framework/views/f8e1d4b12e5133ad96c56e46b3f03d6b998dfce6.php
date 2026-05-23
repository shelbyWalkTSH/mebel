

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <h1 class="mb-4">Полезные статьи</h1>
    
    <div class="row">
        <?php $__empty_1 = true; $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <?php if($article->image): ?>
                        <img src="<?php echo e(asset('storage/' . $article->image)); ?>" 
                             class="card-img-top" 
                             alt="<?php echo e($article->title); ?>"
                             style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <img src="https://placehold.co/600x400/333333/ffffff?text=Статья" 
                             class="card-img-top" 
                             alt="Изображение статьи"
                             style="height: 200px; object-fit: cover;">
                    <?php endif; ?>
                    
                    <div class="card-body">
                        <small class="text-muted">
                            📅 <?php echo e($article->created_at ? $article->created_at->format('d.m.Y') : 'Дата не указана'); ?>

                        </small>
                        <h5 class="card-title mt-2"><?php echo e($article->title); ?></h5>
                        <p class="card-text text-muted"><?php echo e(Str::limit($article->excerpt ?? $article->content, 100)); ?></p>
                        <a href="<?php echo e(route('articles.show', $article->slug)); ?>" class="btn btn-outline-primary">
                            Читать далее →
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    Статей пока нет. Скоро появятся полезные советы!
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="row mt-4">
        <div class="col-12 d-flex justify-content-center">
            <?php echo e($articles->links()); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\localhost\resources\views/articles/index.blade.php ENDPATH**/ ?>