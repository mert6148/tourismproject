@extends('layouts.app')

@section('title', 'Get in touch')
@section('content')
    <section class="page-heading"><div class="container"><span class="eyebrow">TELL US WHAT YOU’RE THINKING</span><h1>Big trip, small question.<br><em>We’re all ears.</em></h1><p>Share a little about what you have in mind. A real person from our travel team will get back to you.</p></div></section>
    <section class="section contact-section"><div class="container contact-grid">
        <aside class="contact-aside"><span class="eyebrow">HERE FOR THE DETAILS</span><h2>Let’s make it<br>feel like yours.</h2><p>Not sure where to start? That’s a great place to start. Tell us what kind of days you love and we’ll take it from there.</p><div class="contact-detail"><span class="contact-icon">✳</span><div><strong>Email us</strong><a href="mailto:hello@elsewhere.travel">hello@elsewhere.travel</a></div></div><div class="contact-detail"><span class="contact-icon">↗</span><div><strong>Find us</strong><span>Thoughtfully planning trips, everywhere.</span></div></div></aside>
        <div class="contact-form-wrap">
            @if (session('status'))<div class="form-success" role="status">{{ session('status') }}</div>@endif
            @if (session('mail_status'))<div class="form-success" role="status">{{ session('mail_status') }}</div>@endif
            @if (session('mail_warning'))<div class="form-warning" role="status">{{ session('mail_warning') }}</div>@endif
            <form class="contact-form" method="POST" action="{{ route('contact.submit') }}" data-contact-form>
                @csrf
                <div class="form-success" role="status" aria-live="polite" data-contact-feedback hidden></div>
                <div class="form-row"><label for="name">Your name</label><input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required>@error('name')<span class="field-error">{{ $message }}</span>@enderror</div>
                <div class="form-row"><label for="email">Email address</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>@error('email')<span class="field-error">{{ $message }}</span>@enderror</div>
                <div class="form-row"><label for="subject">What’s on your mind?</label><input id="subject" name="subject" type="text" value="{{ old('subject', request('subject')) }}" required>@error('subject')<span class="field-error">{{ $message }}</span>@enderror</div>
                <div class="form-row"><label for="message">A little more detail</label><textarea id="message" name="message" rows="5" required>{{ old('message') }}</textarea>@error('message')<span class="field-error">{{ $message }}</span>@enderror</div>
                <button class="button button-dark" type="submit">Send a note <span aria-hidden="true">↗</span></button>
            </form>
        </div>
    </div></section>
@endsection
