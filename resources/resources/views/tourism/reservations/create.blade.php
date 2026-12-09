@extends('layouts.app')

@section('title', 'Request a place on '.$tour->title)
@section('content')
    <section class="page-heading">
        <div class="container">
            <a class="back-link back-link-dark" href="{{ route('trips.show', $tour) }}">← Back to trip</a>
            <span class="eyebrow">LET’S START PLANNING</span>
            <h1>Request a place on<br><em>{{ $tour->title }}.</em></h1>
            <p>This is a no-obligation request, not a confirmed booking. Our team will check availability and get back to you.</p>
        </div>
    </section>
    <section class="section reservation-section">
        <div class="container reservation-layout">
            <div class="contact-form-wrap">
                @if (session('status'))<div class="form-success" role="status">{{ session('status') }}</div>@endif
                @if (session('mail_status'))<div class="form-success" role="status">{{ session('mail_status') }}</div>@endif
                @if (session('mail_warning'))<div class="form-warning" role="status">{{ session('mail_warning') }}</div>@endif
                <form class="contact-form" method="POST" action="{{ route('reservations.store', $tour) }}">
                    @csrf
                    <div class="form-row">
                        <label for="customer_name">Your name</label>
                        <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name') }}" autocomplete="name" maxlength="120" required>
                        @error('customer_name')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-row">
                        <label for="email">Email address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required>
                        @error('email')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-row">
                        <label for="phone">Phone number <span class="optional-label">Optional</span></label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" maxlength="40">
                        @error('phone')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-row form-row-split">
                        <div class="form-row">
                            <label for="guests">Number of guests</label>
                            <input id="guests" name="guests" type="number" min="1" max="12" value="{{ old('guests', 1) }}" required>
                            @error('guests')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-row">
                            <label for="preferred_departure_date">Preferred date <span class="optional-label">Optional</span></label>
                            <input id="preferred_departure_date" name="preferred_departure_date" type="date" min="{{ now()->addDay()->toDateString() }}" value="{{ old('preferred_departure_date') }}">
                            @error('preferred_departure_date')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="form-row">
                        <label for="note">Anything else we should know? <span class="optional-label">Optional</span></label>
                        <textarea id="note" name="note" rows="4" maxlength="3000">{{ old('note') }}</textarea>
                        @error('note')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <button class="button button-dark" type="submit">Send trip request <span aria-hidden="true">↗</span></button>
                </form>
            </div>
            <aside class="booking-card reservation-summary">
                <span class="eyebrow">YOUR TRIP</span>
                <h2>{{ $tour->title }}</h2>
                <p>{{ $tour->destination->name }}, {{ $tour->destination->country }}</p>
                <div class="booking-stat"><span>Duration</span><strong>{{ $tour->duration_days }} days</strong></div>
                <div class="booking-price"><span>From</span><strong>${{ number_format($tour->price) }}</strong><small>per person</small></div>
                <p class="booking-footnote">No payment is taken here. We’ll confirm availability with you first.</p>
            </aside>
        </div>
    </section>
@endsection
