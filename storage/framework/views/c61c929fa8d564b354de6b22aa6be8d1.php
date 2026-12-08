<div
    class="reservation-chatbot"
    data-reservation-chatbot
    data-endpoint="<?php echo e(route('reservations.store', $tour)); ?>"
    data-csrf-token="<?php echo e(csrf_token()); ?>"
    data-tour-title="<?php echo e($tour->title); ?>"
>
    <button
        class="chat-launcher"
        type="button"
        aria-expanded="false"
        aria-controls="reservation-chat-panel"
        data-chat-launcher
    >
        <span aria-hidden="true">✦</span> Plan this trip
    </button>
    <section
        class="chat-panel"
        id="reservation-chat-panel"
        aria-label="Trip reservation assistant"
        data-chat-panel
        hidden
    >
        <header class="chat-header">
            <div>
                <span class="chat-header-kicker">ELSEWHERE TRAVEL</span>
                <h2>Let’s plan your trip</h2>
            </div>
            <button class="chat-close" type="button" aria-label="Close chat" data-chat-close>×</button>
        </header>
        <div class="chat-messages" role="log" aria-live="polite" aria-relevant="additions text" data-chat-messages></div>
        <form class="chat-form" data-chat-form hidden>
            <label class="sr-only" for="reservation-chat-input" data-chat-label>Your answer</label>
            <input id="reservation-chat-input" class="chat-input" type="text" autocomplete="off" data-chat-input>
            <button class="chat-skip" type="button" data-chat-skip hidden>Skip</button>
            <button class="chat-send" type="submit">Send</button>
        </form>
        <div class="chat-actions" data-chat-actions hidden></div>
        <p class="chat-disclaimer">Your request is not a confirmed booking. No payment is taken.</p>
    </section>
</div>
<?php /**PATH C:\wamp64\www\tourismproject\resources\views/tourism/partials/reservation-chatbot.blade.php ENDPATH**/ ?>