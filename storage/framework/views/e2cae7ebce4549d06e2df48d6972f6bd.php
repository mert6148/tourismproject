<h1>New message from the Elsewhere website</h1>
<p><strong>From:</strong> <?php echo e($inquiry->name); ?> (<?php echo e($inquiry->email); ?>)</p>
<p><strong>Subject:</strong> <?php echo e($inquiry->subject); ?></p>
<p><strong>Message:</strong></p>
<p><?php echo nl2br(e($inquiry->message)); ?></p>
<?php /**PATH C:\wamp64\www\tourismproject\resources\views/emails/contact-inquiry.blade.php ENDPATH**/ ?>