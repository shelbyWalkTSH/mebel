

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <h1 class="mb-4">Корзина</h1>
    
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    
    <?php if(empty($cart)): ?>
        <div class="alert alert-info">
            Корзина пуста. <a href="<?php echo e(route('catalog')); ?>">Перейти в каталог</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Товар</th>
                        <th>Цена</th>
                        <th>Количество</th>
                        <th>Сумма</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $total = 0 ?>
                    <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal ?>
                        <tr>
                            <td><?php echo e($item['name']); ?></td>
                            <td><?php echo e(number_format($item['price'], 0)); ?> ₸</td>
                            <td>
                                <form action="<?php echo e(route('cart.update', $id)); ?>" method="POST" style="display: inline;">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>
                                    <input type="number" name="quantity" value="<?php echo e($item['quantity']); ?>" min="1" style="width: 70px;">
                                    <button type="submit" class="btn btn-sm btn-secondary">Обновить</button>
                                </form>
                            </td>
                            <td><?php echo e(number_format($subtotal, 0)); ?> ₸</td>
                            <td>
                                <form action="<?php echo e(route('cart.remove', $id)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <tr class="table-active">
                        <td colspan="3"><strong>Итого:</strong></td>
                        <td colspan="2"><strong><?php echo e(number_format($total, 0)); ?> ₸</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-between">
            <a href="<?php echo e(route('catalog')); ?>" class="btn btn-secondary">Продолжить покупки</a>
            <div>
                <form action="<?php echo e(route('cart.clear')); ?>" method="POST" style="display: inline;">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger">Очистить корзину</button>
                </form>
                <a href="<?php echo e(route('checkout')); ?>" class="btn btn-success">Оформить заказ</a>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\localhost\resources\views/cart.blade.php ENDPATH**/ ?>