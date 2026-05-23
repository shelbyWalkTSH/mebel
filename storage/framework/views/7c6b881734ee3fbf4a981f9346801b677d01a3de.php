

<?php $__env->startSection('content'); ?>
<h1 class="h2 mb-4">Главная</h1>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">Заказов</h5>
                <h2 class="mb-0"><?php echo e($stats['total_orders']); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">Товаров</h5>
                <h2 class="mb-0"><?php echo e($stats['total_products']); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5 class="card-title">Пользователей</h5>
                <h2 class="mb-0"><?php echo e($stats['total_users']); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <h5 class="card-title">Подписчиков</h5>
                <h2 class="mb-0"><?php echo e($stats['total_subscribers']); ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Последние заказы</h5>
            </div>
            <div class="card-body">
                <?php if($recent_orders->count()): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>№</th>
                                <th>Клиент</th>
                                <th>Сумма</th>
                                <th>Статус</th>
                                <th>Дата</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $recent_orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>#<?php echo e($order->order_number); ?></td>
                                    <td><?php echo e($order->user->name ?? 'Гость'); ?></td>
                                    <td><?php echo e(number_format($order->total_amount, 0)); ?> ₸</td>
                                    <td>
                                        <span class="badge bg-<?php echo e($order->status == 'delivered' ? 'success' : 'warning'); ?>">
                                            <?php echo e($order->status); ?>

                                        </span>
                                    </td>
                                    <td><?php echo e($order->created_at->format('d.m.Y')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-muted">Заказов пока нет</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\localhost\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>