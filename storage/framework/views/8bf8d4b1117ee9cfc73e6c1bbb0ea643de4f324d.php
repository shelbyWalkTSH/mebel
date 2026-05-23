

<?php $__env->startSection('content'); ?>
<h1 class="mb-4">Отзывы</h1>

<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Товар</th>
                <th>Автор</th>
                <th>Оценка</th>
                <th>Отзыв</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($review->id); ?></td>
                    <td><?php echo e($review->product->name ?? '-'); ?></td>
                    <td><?php echo e($review->user_name ?? $review->user->name ?? '-'); ?></td>
                    <td>
                        <div class="text-warning">
                            <?php for($i=1;$i<=5;$i++): ?>
                                <?php if($i<=$review->rating): ?> ★ <?php else: ?> ☆ <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                    </td>
                    <td><?php echo e(Str::limit($review->content, 50)); ?></td>
                    <td>
                        <?php if($review->is_approved): ?>
                            <span class="badge bg-success">Опубликован</span>
                        <?php else: ?>
                            <span class="badge bg-warning">На модерации</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if(!$review->is_approved): ?>
                            <form action="<?php echo e(route('admin.reviews.approve', $review)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn btn-sm btn-success">Одобрить</button>
                            </form>
                        <?php endif; ?>
                        <form action="<?php echo e(route('admin.reviews.destroy', $review)); ?>" method="POST" class="d-inline">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить?')">Удалить</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    <?php echo e($reviews->links()); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\localhost\resources\views/admin/reviews/index.blade.php ENDPATH**/ ?>