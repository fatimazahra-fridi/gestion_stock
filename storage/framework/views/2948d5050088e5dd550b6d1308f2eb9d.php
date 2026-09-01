<?php $__env->startSection('title', 'Liste des Produits'); ?>

<?php $__env->startSection('content'); ?>

    <h1 class="mb-4">Liste des Produits</h1>

    
    <?php if(Auth::user()->role === 'AD'): ?>
        <a href="<?php echo e(route('products.form')); ?>" class="btn btn-primary mb-3">+ Ajouter un produit</a>
    <?php endif; ?>

    
    <div class="card mb-4">
        <div class="card-body">
            <form action="<?php echo e(route('products.find')); ?>" method="GET" class="row g-3">
                <div class="col-md-8">
                    <input 
                        type="text" 
                        name="query" 
                        class="form-control" 
                        placeholder="Rechercher un produit..."
                        value="<?php echo e(request('query')); ?>"
                    >
                </div>
                <div class="col-md-3">
                    <select name="criteria" class="form-select">
                        <option value="name" <?php echo e(request('criteria') === 'name' ? 'selected' : ''); ?>>Par nom</option>
                        <option value="description" <?php echo e(request('criteria') === 'description' ? 'selected' : ''); ?>>Par description</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-info w-100">
                        <i class="fas fa-search"></i> Chercher
                    </button>
                </div>
            </form>
        </div>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Nom</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Quantité</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($product->name); ?></td>
                <td><?php echo e($product->category->name); ?></td>
                <td><?php echo e($product->price); ?> MAD</td>
                <td><?php echo e($product->quantity); ?></td>
                <td>
                    
                    <a href="<?php echo e(route('products.show', $product)); ?>" class="btn btn-sm btn-info">Voir</a>
                    
                    
                    <?php if(Auth::user()->role === 'AD'): ?>
                        <a href="<?php echo e(route('products.edit', $product)); ?>" class="btn btn-sm btn-warning">Modifier</a>
                    <?php endif; ?>
                    
                    
                    <?php if(Auth::user()->role === 'AD'): ?>
                        <form action="<?php echo e(route('products.destroy', $product)); ?>" method="POST" class="d-inline"
                              onsubmit="return confirm('Voulez-vous vraiment supprimer ce produit ?');">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <?php echo e($products->links()); ?>


<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\asus\Desktop\MASTER\S2\gestion_stock\resources\views/products/index.blade.php ENDPATH**/ ?>