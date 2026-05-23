

<?php $__env->startSection('content'); ?>
<h1 class="mb-4">Подписчики (<?php echo e($subscribers->total()); ?>)</h1>

<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr><th>ID</th><th>Email</th><th>Статус</th><th>Дата подписки</th><th></th></tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $subscribers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subscriber): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($subscriber->id); ?></td>
                <td><?php echo e($subscriber->email); ?></td>
                <td><?php if($subscriber->is_active): ?><span class="badge bg-success">Активен</span><?php else: ?><span class="badge bg-secondary">Отписан</span><?php endif; ?></td>
                <td><?php echo e($subscriber->created_at->format('d.m.Y H:i')); ?></td>
                <td>
                    <form action="<?php echo e(route('admin.subscribers.destroy', $subscriber)); ?>" method="POST" class="d-inline">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить?')">Удалить</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    <?php echo e($subscribers->links()); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\localhost\resources\views/admin/subscribers/index.blade.php ENDPATH**/ ?>