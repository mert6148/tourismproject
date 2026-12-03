<article class="tour-card">
    <a class="tour-image image-link" href="<?php echo e(route('trips.show', $tour)); ?>">
        <img src="<?php echo e($tour->image_url); ?>" alt="<?php echo e($tour->title); ?>" loading="lazy">
        <?php if($tour->tag): ?><span class="image-tag"><?php echo e($tour->tag); ?></span><?php endif; ?>
        <span class="tour-duration"><?php echo e($tour->duration_days); ?> days</span>
    </a>
    <div class="tour-copy">
        <span class="eyebrow"><?php echo e($tour->destination->name); ?>, <?php echo e($tour->destination->country); ?></span>
        <h3><a href="<?php echo e(route('trips.show', $tour)); ?>"><?php echo e($tour->title); ?></a></h3>
        <p><?php echo e($tour->excerpt); ?></p>
        <div class="tour-card-bottom"><span>From <strong>$<?php echo e(number_format($tour->price)); ?></strong></span><a class="round-arrow" href="<?php echo e(route('trips.show', $tour)); ?>" aria-label="View <?php echo e($tour->title); ?>">↗</a></div>
    </div>
</article>
<?php /**PATH C:\wamp64\www\tourismproject\resources\views/components/tour-card.blade.php ENDPATH**/ ?>