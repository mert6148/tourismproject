<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', 'Thoughtful trips for curious people. Find your next favorite place with Elsewhere.'); ?>">
    <title><?php echo $__env->yieldContent('title', 'Elsewhere Travel'); ?> — Elsewhere</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body>
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="<?php echo e(route('home')); ?>" aria-label="Elsewhere home">
                <span class="brand-mark">e</span><span>elsewhere<span class="brand-period">.</span></span>
            </a>
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="Open navigation">
                <span></span><span></span>
            </button>
            <nav class="primary-nav" id="primary-nav">
                <a class="<?php echo e(request()->routeIs('destinations.*') ? 'active' : ''); ?>" href="<?php echo e(route('destinations.index')); ?>">Destinations</a>
                <a class="<?php echo e(request()->routeIs('trips.*') ? 'active' : ''); ?>" href="<?php echo e(route('trips.index')); ?>">Our trips</a>
                <a class="<?php echo e(request()->routeIs('about') ? 'active' : ''); ?>" href="<?php echo e(route('about')); ?>">Our story</a>
                <a class="nav-contact" href="<?php echo e(route('contact')); ?>">Let’s talk <span aria-hidden="true">↗</span></a>
            </nav>
        </div>
    </header>

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="site-footer">
        <div class="container footer-main">
            <div class="footer-brand">
                <a class="brand brand-light" href="<?php echo e(route('home')); ?>"><span class="brand-mark">e</span><span>elsewhere<span class="brand-period">.</span></span></a>
                <p>Go a little further.<br>Come back a little closer.</p>
            </div>
            <div class="footer-links">
                <div><span class="footer-label">Explore</span><a href="<?php echo e(route('destinations.index')); ?>">Destinations</a><a href="<?php echo e(route('trips.index')); ?>">Our trips</a></div>
                <div><span class="footer-label">Get to know us</span><a href="<?php echo e(route('about')); ?>">Our story</a><a href="<?php echo e(route('contact')); ?>">Contact</a></div>
                <div><span class="footer-label">Say hello</span><a href="mailto:hello@elsewhere.travel">hello@elsewhere.travel</a><span>Made for curious people.</span></div>
            </div>
        </div>
        <div class="container footer-bottom"><span>© <?php echo e(date('Y')); ?> Elsewhere Travel Co.</span><span>Thoughtful travel, better stories.</span></div>
    </footer>
</body>
</html>
<?php /**PATH C:\wamp64\www\tourismproject\resources\views/layouts/app.blade.php ENDPATH**/ ?>