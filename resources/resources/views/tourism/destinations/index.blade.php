@extends('layouts.app')

@section('title', 'Destinations')
@section('content')
    <section class="page-heading"><div class="container"><span class="eyebrow">GO WHERE YOU FEEL SOMETHING</span><h1>Somewhere is<br><em>closer than you think.</em></h1><p>From slow coastal days to faraway city nights, find a place that feels like your kind of somewhere.</p></div></section>
    <section class="section listing-section"><div class="container"><div class="destination-grid destination-grid-list">
        @forelse ($destinations as $destination)
            @include('components.destination-card', ['destination' => $destination])
        @empty
            <p class="empty-state">New destinations are on their way. Check back soon.</p>
        @endforelse
    </div>
    @if ($destinations->hasPages())<div class="pagination-wrap">{{ $destinations->links() }}</div>@endif
    </div></section>
@endsection
