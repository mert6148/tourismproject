

<?php $__env->startSection('title', 'Our trips'); ?>
<?php $__env->startSection('content'); ?>
    <section class="page-heading"><div class="container"><span class="eyebrow">GOOD DAYS, ALREADY THOUGHT THROUGH</span><h1>Trips with a little<br><em>more feeling.</em></h1><p>Small-group journeys with local people, lovely places to stay and just enough plan to make room for the unexpected.</p></div></section>
    <section class="section listing-section"><div class="container">
    <form class="tour-filters" method="GET" action="<?php echo e(route('trips.index')); ?>">
        <div class="form-row">
            <label for="tour-search">Search trips</label>
            <input id="tour-search" name="q" type="search" value="<?php echo e(request('q')); ?>" placeholder="Trip, destination or country">
        </div>
        <div class="form-row">
            <label for="tour-destination">Destination</label>
            <select id="tour-destination" name="destination">
                <option value="">All destinations</option>
                <?php $__currentLoopData = $destinations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $destination): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($destination->slug); ?>" <?php if(request('destination') === $destination->slug): echo 'selected'; endif; ?>><?php echo e($destination->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="form-row">
            <label for="tour-min-price">Min. price</label>
            <input id="tour-min-price" name="min_price" type="number" min="0" step="1" value="<?php echo e(request('min_price')); ?>" placeholder="$0">
        </div>
        <div class="form-row">
            <label for="tour-max-price">Max. price</label>
            <input id="tour-max-price" name="max_price" type="number" min="0" step="1" value="<?php echo e(request('max_price')); ?>" placeholder="No limit">
        </div>
        <div class="tour-filter-actions">
            <button class="button button-dark" type="submit">Find trips</button>
            <a class="text-link" href="<?php echo e(route('trips.index')); ?>">Clear</a>
        </div>
    </form>
    <div class="tour-grid">
        <?php $__empty_1 = true; $__currentLoopData = $tours; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tour): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php echo $__env->make('components.tour-card', ['tour' => $tour], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="empty-state">No trips match those filters. Try changing your search.</p>
        <?php endif; ?>
    </div>
    <?php if($tours->hasPages()): ?><div class="pagination-wrap"><?php echo e($tours->links()); ?></div><?php endif; ?>
    </div></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\tourismproject\resources\views/tourism/trips/index.blade.php ENDPATH**/ ?>