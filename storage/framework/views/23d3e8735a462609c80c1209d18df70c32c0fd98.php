

<?php $__env->startSection('content'); ?>
<h1><?php echo e(isset($product) ? 'Редактировать' : 'Добавить'); ?> товар</h1>

<form action="<?php echo e(isset($product) ? route('products.update', $product) : route('products.store')); ?>" 
      method="POST" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php if(isset($product)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

    <div class="mb-3">
        <label>Название</label>
        <input type="text" name="name" class="form-control" value="<?php echo e(old('name', $product->name ?? '')); ?>" required>
    </div>

    <div class="mb-3">
        <label>Категория</label>
        <select name="category_id" class="form-control" required>
            <option value="">Выберите</option>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($category->id); ?>" <?php echo e(isset($product) && $product->category_id == $category->id ? 'selected' : ''); ?>>
                    <?php echo e($category->name); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Цена (₸)</label>
        <input type="number" name="price" class="form-control" value="<?php echo e(old('price', $product->price ?? '')); ?>" required>
    </div>

    <div class="mb-3">
        <label>Старая цена (опционально)</label>
        <input type="number" name="old_price" class="form-control" value="<?php echo e(old('old_price', $product->old_price ?? '')); ?>">
    </div>

    <div class="mb-3">
        <label>Описание</label>
        <textarea name="description" class="form-control" rows="5"><?php echo e(old('description', $product->description ?? '')); ?></textarea>
    </div>

    <div class="mb-3">
        <label>Изображение</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        <?php if(isset($product) && $product->image): ?>
            <img src="<?php echo e($product->image); ?>" width="100" class="mt-2">
        <?php endif; ?>
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="form-check">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" <?php echo e(isset($product) && $product->is_active ? 'checked' : ''); ?>>
                <label class="form-check-label">Активен</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-check">
                <input type="checkbox" name="is_hit" value="1" class="form-check-input" <?php echo e(isset($product) && $product->is_hit ? 'checked' : ''); ?>>
                <label class="form-check-label">Хит продаж</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-check">
                <input type="checkbox" name="is_new" value="1" class="form-check-input" <?php echo e(isset($product) && $product->is_new ? 'checked' : ''); ?>>
                <label class="form-check-label">Новинка</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-check">
                <input type="checkbox" name="is_sale" value="1" class="form-check-input" <?php echo e(isset($product) && $product->is_sale ? 'checked' : ''); ?>>
                <label class="form-check-label">Распродажа</label>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary mt-3">Сохранить</button>
</form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\localhost\resources\views/admin/products/create.blade.php ENDPATH**/ ?>