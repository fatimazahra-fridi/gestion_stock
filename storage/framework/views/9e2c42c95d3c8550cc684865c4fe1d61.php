<?php $__env->startSection('title', 'Détail Produit'); ?>

<?php $__env->startSection('content'); ?>

    <h1 class="mb-4"><?php echo e($product->name); ?></h1>

    <table class="table table-bordered">
        <tr><th>Nom</th><td><?php echo e($product->name); ?></td></tr>
        <tr><th>Description</th><td><?php echo e($product->description ?? '-'); ?></td></tr>
        <tr><th>Prix</th><td><?php echo e($product->price); ?> MAD</td></tr>
        <tr><th>Quantité</th><td><?php echo e($product->quantity); ?></td></tr>
        <tr><th>Catégorie</th><td><?php echo e($product->category->name); ?></td></tr>
        <tr><th>Créé le</th><td><?php echo e($product->created_at->format('d/m/Y')); ?></td></tr>
    </table>

    
    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-secondary">Retour à la liste</a>
    
    
    <?php if(Auth::user()->role === 'AD'): ?>
        <a href="<?php echo e(route('products.edit', $product)); ?>" class="btn btn-warning">Modifier</a>
    <?php endif; ?>

    
    <?php if(Auth::user()->role === 'AD'): ?>
        <form action="<?php echo e(route('products.destroy', $product)); ?>" method="POST" class="d-inline"
              onsubmit="return confirm('Voulez-vous vraiment supprimer ce produit ?');">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="submit" class="btn btn-danger">Supprimer</button>
        </form>
    <?php endif; ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\asus\Desktop\MASTER\S2\gestion_stock\resources\views/products/show.blade.php ENDPATH**/ ?>