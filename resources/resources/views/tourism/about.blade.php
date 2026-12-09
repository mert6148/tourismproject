@extends('layouts.app')

@section('title', 'Our story')
@section('content')
    <section class="page-hero page-hero-about">
        <div class="container page-hero-content"><span class="eyebrow eyebrow-light">A LITTLE ABOUT US</span><h1>We believe the<br><em>way you go matters.</em></h1><p>We make thoughtful trips for people who want to feel a place, not just see it.</p></div>
    </section>
    <section class="section story-section">
        <div class="container story-grid">
            <div class="story-image"><img src="https://images.unsplash.com/photo-1527631746610-bca00a040d60?auto=format&fit=crop&w=1400&q=85" alt="Travelers sharing a moment on a mountain trail" loading="lazy"></div>
            <div class="story-copy"><span class="eyebrow">THE ELSEWHERE DIFFERENCE</span><h2>More than a place.<br>A feeling you bring home.</h2><p>Elsewhere started with a simple idea: travel is at its best when it brings us closer—to the people who live there, to the world around us, and to each other.</p><p>So we build small-group journeys with local people at their heart. The kind of trips that leave room for a wrong turn, a second coffee, and a conversation you didn’t see coming.</p><a class="text-link" href="{{ route('trips.index') }}">Find a trip that feels like you <span aria-hidden="true">↗</span></a></div>
        </div>
    </section>
    <section class="values-band about-values"><div class="container values-inner"><div class="values-title"><span class="eyebrow eyebrow-light">WHAT WE TRAVEL BY</span><h2>Good trips leave<br><em>good things behind.</em></h2></div><div class="value-item"><span class="value-number">01</span><div><h3>People first</h3><p>We work with local hosts and independent makers, sharing the good stuff fairly.</p></div></div><div class="value-item"><span class="value-number">02</span><div><h3>Curiosity always</h3><p>We make space to learn, listen and look beyond the obvious.</p></div></div><div class="value-item"><span class="value-number">03</span><div><h3>Light on the land</h3><p>We choose slower routes and smaller footprints wherever we can.</p></div></div></div></section>
    <section class="section about-cta"><div class="container"><span class="eyebrow">READY WHEN YOU ARE</span><h2>The world’s a big place.<br>Let’s go meet it.</h2><a class="button button-dark" href="{{ route('contact') }}">Start a conversation <span aria-hidden="true">↗</span></a></div></section>
@endsection
