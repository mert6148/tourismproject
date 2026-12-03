

<?php $__env->startSection('title', 'Find your somewhere'); ?>
<?php $__env->startSection('meta_description', 'Thoughtful small-group trips and local experiences for your next favorite place.'); ?>

<?php $__env->startSection('content'); ?>
    <section class="hero">
        <div class="hero-photo" role="img" aria-label="Sunrise over a Mediterranean coastal village"></div>
        <div class="hero-shade"></div>
        <div class="container hero-content">
            <span class="hero-kicker"><span class="kicker-line"></span> SMALL-GROUP TRAVEL, BIG-HEARTED</span>
            <h1>Find your<br><em>somewhere.</em></h1>
            <p>For the winding roads, the long lunches, and the places that stay with you long after you’ve left.</p>
            <a class="button button-light" href="<?php echo e(route('trips.index')); ?>">Find your next trip <span aria-hidden="true">↗</span></a>
        </div>
        <div class="hero-note"><span>01</span> Made for the moments in between</div>
        <a class="scroll-hint" href="#destinations" aria-label="Scroll to explore"><span></span> SCROLL TO EXPLORE</a>
    </section>

    <section class="intro-strip">
        <div class="container intro-strip-inner">
            <span class="eyebrow">A DIFFERENT WAY TO GO</span>
            <p>Less checklist, more <em>connection.</em></p>
            <a class="text-link" href="<?php echo e(route('about')); ?>">Get to know us <span aria-hidden="true">↗</span></a>
        </div>
    </section>

    <section class="section section-destinations" id="destinations">
        <div class="container">
            <div class="section-heading">
                <div><span class="eyebrow">THE WORLD, A LITTLE CLOSER</span><h2>Places with a pulse.</h2></div>
                <a class="text-link" href="<?php echo e(route('destinations.index')); ?>">All destinations <span aria-hidden="true">↗</span></a>
            </div>
            <div class="destination-grid">
                <?php $__currentLoopData = $destinations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $destination): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php echo $__env->make('components.destination-card', ['destination' => $destination], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <section class="values-band">
        <div class="container values-inner">
            <div class="values-title"><span class="eyebrow eyebrow-light">GO WELL. FEEL MORE.</span><h2>Travel can take you<br><em>somewhere deeper.</em></h2></div>
            <div class="value-item"><span class="value-number">01</span><div><h3>Local, always</h3><p>Real people, small businesses, and the kind of welcome you can’t put on an itinerary.</p></div></div>
            <div class="value-item"><span class="value-number">02</span><div><h3>Room to roam</h3><p>Thoughtful plans with breathing space. The best moments don’t always make the schedule.</p></div></div>
            <div class="value-item"><span class="value-number">03</span><div><h3>Small by nature</h3><p>Fewer people, lighter footprints, and more chances to find your own way in.</p></div></div>
        </div>
    </section>

    <section class="section section-trips">
        <div class="container">
            <div class="section-heading">
                <div><span class="eyebrow">GOOD DAYS, ALREADY THOUGHT THROUGH</span><h2>A few ways to wander.</h2></div>
                <a class="text-link" href="<?php echo e(route('trips.index')); ?>">See all trips <span aria-hidden="true">↗</span></a>
            </div>
            <div class="tour-grid">
                <?php $__currentLoopData = $tours; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tour): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php echo $__env->make('components.tour-card', ['tour' => $tour], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <section class="closing-cta">
        <div class="container closing-inner">
            <div><span class="eyebrow eyebrow-light">YOUR NEXT CHAPTER IS OUT THERE</span><h2>Let’s find your<br><em>kind of adventure.</em></h2></div>
            <a class="button button-light" href="<?php echo e(route('contact')); ?>">Tell us what you’re dreaming of <span aria-hidden="true">↗</span></a>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\tourismproject\resources\views/tourism/home.blade.php ENDPATH**/ ?>