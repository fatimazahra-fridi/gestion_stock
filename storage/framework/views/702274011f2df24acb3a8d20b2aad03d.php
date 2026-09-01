

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Résultats de recherche : "<?php echo e($query); ?>"</h2>
        <a href="<?php echo e(route('categories.index')); ?>" class="btn btn-secondary">
            Retour à la liste
        </a>
    </div>

    
    <div class="card mb-4">
        <div class="card-body">
            <form action="<?php echo e(route('categories.find')); ?>" method="GET" class="row g-3">
                <div class="col-md-10">
                    <input 
                        type="text" 
                        name="query" 
                        class="form-control" 
                        placeholder="Rechercher une catégorie..."
                        value="<?php echo e(request('query')); ?>"
                    >
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-info w-100">
                        <i class="fas fa-search"></i> Chercher
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if($categories->count() > 0): ?>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Nb Produits</th>
                    <?php if(Auth::check() && Auth::user()->role === 'AD'): ?>
                    <th>Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($category->id); ?></td>
                    <td><?php echo e($category->name); ?></td>
                    <td><?php echo e($category->description); ?></td>
                    <td><?php echo e($category->products->count()); ?></td>
                    <?php if(Auth::check() && Auth::user()->role === 'AD'): ?>
                    <td>
                        <a href="<?php echo e(route('categories.edit', $category->id)); ?>" 
                           class="btn btn-warning btn-sm">
                            Modifier
                        </a>
                        <form action="<?php echo e(route('categories.destroy', $category->id)); ?>" 
                              method="POST" style="display:inline"
                              onsubmit="return confirm('Confirmer la suppression ?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger btn-sm">
                                Supprimer
                            </button>
                        </form>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info text-center" role="alert">
            <h5>Aucune catégorie trouvée pour "<?php echo e($query); ?>"</h5>
            <p>Essayez une autre recherche</p>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\asus\Desktop\MASTER\S2\gestion_stock\resources\views/categories/find.blade.php ENDPATH**/ ?>