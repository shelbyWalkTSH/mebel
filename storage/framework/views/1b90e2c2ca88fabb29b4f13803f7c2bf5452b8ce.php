

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="row">
        <div class="col-md-3">
            <div class="list-group">
                <a href="<?php echo e(route('profile.index')); ?>" class="list-group-item list-group-item-action">Профиль</a>
                <a href="<?php echo e(route('profile.orders')); ?>" class="list-group-item list-group-item-action active">Мои заказы</a>
            </div>
        </div>
        <div class="col-md-9">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">История заказов</h5>
                </div>
                <div class="card-body">
                    <?php if(isset($orders) && $orders->count() > 0): ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>№ заказа</th>
                                        <th>Дата</th>
                                        <th>Сумма</th>
                                        <th>Статус</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td>#<?php echo e($order->order_number); ?></td>
                                            <td><?php echo e($order->created_at->format('d.m.Y')); ?></td>
                                            <td><?php echo e(number_format($order->total_amount, 0)); ?> ₸</td>
                                            <td>
                                                <span class="badge bg-<?php echo e($order->status == 'delivered' ? 'success' : 'warning'); ?>">
                                                    <?php echo e($order->status); ?>

                                                </span>
                                             </td>
                                            <td>
                                                <a href="<?php echo e(route('profile.order.show', $order)); ?>" class="btn btn-sm btn-outline-primary">Детали</a>
                                             </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                        <?php echo e($orders->links()); ?>

                    <?php else: ?>
                        <div class="text-center py-5">
                            <p class="text-muted mb-3">У вас пока нет заказов</p>
                            <a href="<?php echo e(route('catalog')); ?>" class="btn btn-primary">Перейти в каталог</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\localhost\resources\views/profile/orders.blade.php ENDPATH**/ ?>