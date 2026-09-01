<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h2>Recherche de produits</h2>

    
    <form method="GET" action="<?php echo e(route('products.find')); ?>" class="mb-4">
        <div class="row">
            <div class="col-md-5">
                <input type="text" name="query" class="form-control" 
                       placeholder="Rechercher..." 
                       value="<?php echo e(request('query')); ?>">
            </div>
            <div class="col-md-4">
                <select name="critere" class="form-select">
                    <option value="name" <?php echo e(request('critere') == 'name' ? 'selected' : ''); ?>>
                        Nom
                    </option>
                    <option value="description" <?php echo e(request('critere') == 'description' ? 'selected' : ''); ?>>
                        Description
                    </option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    Rechercher
                </button>
            </div>
        </div>
    </form>

    
    <?php if(isset($products)): ?>
        <?php if($products->isEmpty()): ?>
            <div class="alert alert-warning">
                Aucun produit trouvé.
            </div>
        <?php else: ?>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Nom</th>
                        <th>Description</th>
                        <th>Prix</th>
                        <th>Quantité</th>
                        <th>Catégorie</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($product->name); ?></td>
                        <td><?php echo e($product->description); ?></td>
                        <td><?php echo e($product->price); ?> DH</td>
                        <td><?php echo e($product->quantity); ?></td>
                        <td><?php echo e($product->category->name); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\asus\Desktop\MASTER\S2\gestion_stock\resources\views/products/find.blade.php ENDPATH**/ ?>