<article class="destination-card">
    <a class="destination-image image-link" href="{{ route('destinations.show', $destination) }}">
        <img src="{{ $destination->image_url }}" alt="{{ $destination->name }}" loading="lazy">
        @if ($destination->tag)<span class="image-tag">{{ $destination->tag }}</span>@endif
    </a>
    <div class="card-copy">
        <span class="eyebrow">{{ $destination->country }}@if($destination->region) <span class="dot-separator">·</span> {{ $destination->region }}@endif</span>
        <h3><a href="{{ route('destinations.show', $destination) }}">{{ $destination->name }}</a></h3>
        <p>{{ $destination->excerpt }}</p>
        <a class="text-link" href="{{ route('destinations.show', $destination) }}">Explore destination <span aria-hidden="true">↗</span></a>
    </div>
</article>
