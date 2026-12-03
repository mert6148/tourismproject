<article class="tour-card">
    <a class="tour-image image-link" href="{{ route('trips.show', $tour) }}">
        <img src="{{ $tour->image_url }}" alt="{{ $tour->title }}" loading="lazy">
        @if ($tour->tag)<span class="image-tag">{{ $tour->tag }}</span>@endif
        <span class="tour-duration">{{ $tour->duration_days }} days</span>
    </a>
    <div class="tour-copy">
        <span class="eyebrow">{{ $tour->destination->name }}, {{ $tour->destination->country }}</span>
        <h3><a href="{{ route('trips.show', $tour) }}">{{ $tour->title }}</a></h3>
        <p>{{ $tour->excerpt }}</p>
        <div class="tour-card-bottom"><span>From <strong>${{ number_format($tour->price) }}</strong></span><a class="round-arrow" href="{{ route('trips.show', $tour) }}" aria-label="View {{ $tour->title }}">↗</a></div>
    </div>
</article>
