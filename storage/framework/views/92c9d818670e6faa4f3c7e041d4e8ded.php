<h1>We’ve received your trip request</h1>
<p>Hi <?php echo e($reservation->customer_name); ?>,</p>
<p>Thanks for your interest in <strong><?php echo e($reservation->tourPackage->title); ?></strong> in <?php echo e($reservation->tourPackage->destination->name); ?>.</p>
<p>We’ve saved your request for <?php echo e($reservation->guests); ?> <?php echo e(\Illuminate\Support\Str::plural('guest', $reservation->guests)); ?><?php if($reservation->preferred_departure_date): ?> with a preferred date of <?php echo e($reservation->preferred_departure_date->format('F j, Y')); ?><?php endif; ?>.</p>
<p>Our travel team will contact you to discuss availability. Your trip is not confirmed yet, and no payment has been taken.</p>
<?php /**PATH C:\wamp64\www\tourismproject\resources\views/emails/reservation-confirmation.blade.php ENDPATH**/ ?>