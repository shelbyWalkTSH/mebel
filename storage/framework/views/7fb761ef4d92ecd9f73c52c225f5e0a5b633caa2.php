

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Управление статьями</h1>
    <a href="<?php echo e(route('admin.articles.create')); ?>" class="btn btn-primary">+ Добавить статью</a>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Статус</th>
                <th>Дата</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($article->id); ?></td>
                    <td><?php echo e($article->title); ?></td>
                    <td>
                        <?php if($article->is_active): ?>
                            <span class="badge bg-success">Активна</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Скрыта</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($article->created_at): ?>
                            <?php echo e($article->created_at->format('d.m.Y')); ?>

                        <?php else: ?>
                            Не указана
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?php echo e(route('admin.articles.edit', $article)); ?>" class="btn btn-sm btn-primary">Ред.</a>
                        <form action="<?php echo e(route('admin.articles.destroy', $article)); ?>" method="POST" class="d-inline">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить статью?')">Уд.</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="text-center">Статей пока нет</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <?php echo e($articles->links()); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\localhost\resources\views/admin/articles/index.blade.php ENDPATH**/ ?>