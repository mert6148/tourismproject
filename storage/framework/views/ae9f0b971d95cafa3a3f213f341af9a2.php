<h1>New trip request</h1>
<p><strong>Trip:</strong> <?php echo e($reservation->tourPackage->title); ?></p>
<p><strong>Name:</strong> <?php echo e($reservation->customer_name); ?></p>
<p><strong>Email:</strong> <?php echo e($reservation->email); ?></p>
<?php if($reservation->phone): ?><p><strong>Phone:</strong> <?php echo e($reservation->phone); ?></p><?php endif; ?>
<p><strong>Guests:</strong> <?php echo e($reservation->guests); ?></p>
<p><strong>Preferred date:</strong> <?php echo e($reservation->preferred_departure_date?->format('F j, Y') ?? 'Not specified'); ?></p>
<?php if($reservation->note): ?><p><strong>Note:</strong><br><?php echo nl2br(e($reservation->note)); ?></p><?php endif; ?>
<p>Request status: <?php echo e(ucfirst($reservation->status)); ?>. This request is not yet a confirmed booking.</p>
<?php /**PATH C:\wamp64\www\tourismproject\resources\views/emails/reservation-notification.blade.php ENDPATH**/ ?>