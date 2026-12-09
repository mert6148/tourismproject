@extends('layouts.app')

@section('title', 'Our trips')
@section('content')
    <section class="page-heading"><div class="container"><span class="eyebrow">GOOD DAYS, ALREADY THOUGHT THROUGH</span><h1>Trips with a little<br><em>more feeling.</em></h1><p>Small-group journeys with local people, lovely places to stay and just enough plan to make room for the unexpected.</p></div></section>
    <section class="section listing-section"><div class="container">
    <form class="tour-filters" method="GET" action="{{ route('trips.index') }}">
        <div class="form-row">
            <label for="tour-search">Search trips</label>
            <input id="tour-search" name="q" type="search" value="{{ request('q') }}" placeholder="Trip, destination or country">
        </div>
        <div class="form-row">
            <label for="tour-destination">Destination</label>
            <select id="tour-destination" name="destination">
                <option value="">All destinations</option>
                @foreach ($destinations as $destination)
                    <option value="{{ $destination->slug }}" @selected(request('destination') === $destination->slug)>{{ $destination->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-row">
            <label for="tour-min-price">Min. price</label>
            <input id="tour-min-price" name="min_price" type="number" min="0" step="1" value="{{ request('min_price') }}" placeholder="$0">
        </div>
        <div class="form-row">
            <label for="tour-max-price">Max. price</label>
            <input id="tour-max-price" name="max_price" type="number" min="0" step="1" value="{{ request('max_price') }}" placeholder="No limit">
        </div>
        <div class="tour-filter-actions">
            <button class="button button-dark" type="submit">Find trips</button>
            <a class="text-link" href="{{ route('trips.index') }}">Clear</a>
        </div>
    </form>
    <div class="tour-grid">
        @forelse ($tours as $tour)
            @include('components.tour-card', ['tour' => $tour])
        @empty
            <p class="empty-state">No trips match those filters. Try changing your search.</p>
        @endforelse
    </div>
    @if ($tours->hasPages())<div class="pagination-wrap">{{ $tours->links() }}</div>@endif
    </div></section>
@endsection
