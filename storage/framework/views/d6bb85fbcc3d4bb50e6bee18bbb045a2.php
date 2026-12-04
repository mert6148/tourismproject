

<?php $__env->startSection('title', 'Request a place on '.$tour->title); ?>
<?php $__env->startSection('content'); ?>
    <section class="page-heading">
        <div class="container">
            <a class="back-link back-link-dark" href="<?php echo e(route('trips.show', $tour)); ?>">← Back to trip</a>
            <span class="eyebrow">LET’S START PLANNING</span>
            <h1>Request a place on<br><em><?php echo e($tour->title); ?>.</em></h1>
            <p>This is a no-obligation request, not a confirmed booking. Our team will check availability and get back to you.</p>
        </div>
    </section>
    <section class="section reservation-section">
        <div class="container reservation-layout">
            <div class="contact-form-wrap">
                <?php if(session('status')): ?><div class="form-success" role="status"><?php echo e(session('status')); ?></div><?php endif; ?>
                <?php if(session('mail_status')): ?><div class="form-success" role="status"><?php echo e(session('mail_status')); ?></div><?php endif; ?>
                <?php if(session('mail_warning')): ?><div class="form-warning" role="status"><?php echo e(session('mail_warning')); ?></div><?php endif; ?>
                <form class="contact-form" method="POST" action="<?php echo e(route('reservations.store', $tour)); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="form-row">
                        <label for="customer_name">Your name</label>
                        <input id="customer_name" name="customer_name" type="text" value="<?php echo e(old('customer_name')); ?>" autocomplete="name" maxlength="120" required>
                        <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="form-row">
                        <label for="email">Email address</label>
                        <input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" autocomplete="email" maxlength="255" required>
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="form-row">
                        <label for="phone">Phone number <span class="optional-label">Optional</span></label>
                        <input id="phone" name="phone" type="tel" value="<?php echo e(old('phone')); ?>" autocomplete="tel" maxlength="40">
                        <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="form-row form-row-split">
                        <div class="form-row">
                            <label for="guests">Number of guests</label>
                            <input id="guests" name="guests" type="number" min="1" max="12" value="<?php echo e(old('guests', 1)); ?>" required>
                            <?php $__errorArgs = ['guests'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="form-row">
                            <label for="preferred_departure_date">Preferred date <span class="optional-label">Optional</span></label>
                            <input id="preferred_departure_date" name="preferred_departure_date" type="date" min="<?php echo e(now()->addDay()->toDateString()); ?>" value="<?php echo e(old('preferred_departure_date')); ?>">
                            <?php $__errorArgs = ['preferred_departure_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                    <div class="form-row">
                        <label for="note">Anything else we should know? <span class="optional-label">Optional</span></label>
                        <textarea id="note" name="note" rows="4" maxlength="3000"><?php echo e(old('note')); ?></textarea>
                        <?php $__errorArgs = ['note'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <button class="button button-dark" type="submit">Send trip request <span aria-hidden="true">↗</span></button>
                </form>
            </div>
            <aside class="booking-card reservation-summary">
                <span class="eyebrow">YOUR TRIP</span>
                <h2><?php echo e($tour->title); ?></h2>
                <p><?php echo e($tour->destination->name); ?>, <?php echo e($tour->destination->country); ?></p>
                <div class="booking-stat"><span>Duration</span><strong><?php echo e($tour->duration_days); ?> days</strong></div>
                <div class="booking-price"><span>From</span><strong>$<?php echo e(number_format($tour->price)); ?></strong><small>per person</small></div>
                <p class="booking-footnote">No payment is taken here. We’ll confirm availability with you first.</p>
            </aside>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\tourismproject\resources\views/tourism/reservations/create.blade.php ENDPATH**/ ?>