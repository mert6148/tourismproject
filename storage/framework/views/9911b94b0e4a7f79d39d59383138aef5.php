<article class="destination-card">
    <a class="destination-image image-link" href="<?php echo e(route('destinations.show', $destination)); ?>">
        <img src="<?php echo e($destination->image_url); ?>" alt="<?php echo e($destination->name); ?>" loading="lazy">
        <?php if($destination->tag): ?><span class="image-tag"><?php echo e($destination->tag); ?></span><?php endif; ?>
    </a>
    <div class="card-copy">
        <span class="eyebrow"><?php echo e($destination->country); ?><?php if($destination->region): ?> <span class="dot-separator">·</span> <?php echo e($destination->region); ?><?php endif; ?></span>
        <h3><a href="<?php echo e(route('destinations.show', $destination)); ?>"><?php echo e($destination->name); ?></a></h3>
        <p><?php echo e($destination->excerpt); ?></p>
        <a class="text-link" href="<?php echo e(route('destinations.show', $destination)); ?>">Explore destination <span aria-hidden="true">↗</span></a>
    </div>
</article>
<?php /**PATH C:\wamp64\www\tourismproject\resources\views/components/destination-card.blade.php ENDPATH**/ ?>