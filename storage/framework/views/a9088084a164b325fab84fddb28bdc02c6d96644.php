

<?php $__env->startSection('content'); ?>
<h1 class="mb-4">Заказы</h1>

<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>№</th>
                <th>Клиент</th>
                <th>Телефон</th>
                <th>Сумма</th>
                <th>Статус</th>
                <th>Дата</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td>#<?php echo e($order->order_number); ?></td>
                    <td><?php echo e($order->user->name ?? 'Гость'); ?> (<a href="mailto:<?php echo e($order->user->email ?? ''); ?>"><?php echo e($order->user->email ?? '-'); ?></a>)</td>
                    <td><?php echo e($order->phone); ?></td>
                    <td><?php echo e(number_format($order->total_amount, 0)); ?> ₸</td>
                    <td>
                        <span class="badge bg-<?php echo e($order->status == 'delivered' ? 'success' : ($order->status == 'cancelled' ? 'danger' : 'warning')); ?>">
                            <?php echo e($order->status); ?>

                        </span>
                    </td>
                    <td><?php echo e($order->created_at->format('d.m.Y H:i')); ?></td>
                    <td>
                        <a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="btn btn-sm btn-info">Детали</a>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    <?php echo e($orders->links()); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\localhost\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>