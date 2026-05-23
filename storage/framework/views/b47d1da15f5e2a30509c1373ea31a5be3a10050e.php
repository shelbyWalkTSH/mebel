

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Товары</h1>
    <a href="<?php echo e(route('products.create')); ?>" class="btn btn-primary">+ Добавить товар</a>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Изображение</th>
                <th>Название</th>
                <th>Категория</th>
                <th>Цена</th>
                <th>Хит</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($product->id); ?></td>
                    <td>
                        <?php if($product->image): ?>
                            <img src="<?php echo e($product->image); ?>" width="50" height="50" style="object-fit: cover;">
                        <?php else: ?>
                            <div class="bg-secondary" style="width:50px;height:50px;"></div>
                        <?php endif; ?>
                    </td>
                    <td><?php echo e($product->name); ?></td>
                    <td><?php echo e($product->category->name ?? '-'); ?></td>
                    <td><?php echo e(number_format($product->price, 0)); ?> ₸</td>
                    <td>
                        <form action="<?php echo e(route('admin.products.toggle-hit', $product)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-sm <?php echo e($product->is_hit ? 'btn-warning' : 'btn-secondary'); ?>">
                                <?php echo e($product->is_hit ? '★ Хит' : '☆'); ?>

                            </button>
                        </form>
                    </td>
                    <td>
                        <a href="<?php echo e(route('products.edit', $product)); ?>" class="btn btn-sm btn-primary">Ред.</a>
                        <form action="<?php echo e(route('products.destroy', $product)); ?>" method="POST" class="d-inline">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить?')">Уд.</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    <?php echo e($products->links()); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\localhost\resources\views/admin/products/index.blade.php ENDPATH**/ ?>