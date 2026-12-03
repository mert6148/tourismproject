@extends('layouts.app')

@section('title', 'Our trips')
@section('content')
    <section class="page-heading"><div class="container"><span class="eyebrow">GOOD DAYS, ALREADY THOUGHT THROUGH</span><h1>Trips with a little<br><em>more feeling.</em></h1><p>Small-group journeys with local people, lovely places to stay and just enough plan to make room for the unexpected.</p></div></section>
    <section class="section listing-section"><div class="container"><div class="tour-grid">
        @forelse ($tours as $tour)
            @include('components.tour-card', ['tour' => $tour])
        @empty
            <p class="empty-state">Our next trips are being planned. Check back soon.</p>
        @endforelse
    </div>
    @if ($tours->hasPages())<div class="pagination-wrap">{{ $tours->links() }}</div>@endif
    </div></section>
@endsection
