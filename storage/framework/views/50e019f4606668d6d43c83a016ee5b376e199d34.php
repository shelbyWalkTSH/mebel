

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between">
    <h1>Заказ #<?php echo e($order->order_number); ?></h1>
    <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-secondary">Назад</a>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Информация о заказе</div>
            <div class="card-body">
                <p><strong>Клиент:</strong> <?php echo e($order->user->name ?? 'Гость'); ?></p>
                <p><strong>Email:</strong> <?php echo e($order->user->email ?? '-'); ?></p>
                <p><strong>Телефон:</strong> <?php echo e($order->phone); ?></p>
                <p><strong>Адрес доставки:</strong> <?php echo e($order->delivery_address); ?></p>
                <p><strong>Способ оплаты:</strong> <?php echo e($order->payment_method == 'cash' ? 'Наличные' : 'Банковская карта'); ?></p>
                <p><strong>Комментарий:</strong> <?php echo e($order->comment ?: 'Нет'); ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Статус заказа</div>
            <div class="card-body">
                <form action="<?php echo e(route('admin.orders.status', $order)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="row">
                        <div class="col-8">
                            <select name="status" class="form-control">
                                <option value="pending" <?php echo e($order->status == 'pending' ? 'selected' : ''); ?>>Ожидает</option>
                                <option value="processing" <?php echo e($order->status == 'processing' ? 'selected' : ''); ?>>В обработке</option>
                                <option value="shipped" <?php echo e($order->status == 'shipped' ? 'selected' : ''); ?>>Отправлен</option>
                                <option value="delivered" <?php echo e($order->status == 'delivered' ? 'selected' : ''); ?>>Доставлен</option>
                                <option value="cancelled" <?php echo e($order->status == 'cancelled' ? 'selected' : ''); ?>>Отменён</option>
                            </select>
                        </div>
                        <div class="col-4">
                            <button type="submit" class="btn btn-primary w-100">Обновить</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">Товары в заказе</div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr><th>Товар</th><th>Кол-во</th><th>Цена</th><th>Сумма</th></tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($item->product->name ?? 'Товар удалён'); ?></td>
                                <td><?php echo e($item->quantity); ?></td>
                                <td><?php echo e(number_format($item->price, 0)); ?> ₸</td>
                                <td><?php echo e(number_format($item->price * $item->quantity, 0)); ?> ₸</td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="3">Итого:</td>
                            <td><?php echo e(number_format($order->total_amount, 0)); ?> ₸</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\localhost\resources\views/admin/orders/show.blade.php ENDPATH**/ ?>