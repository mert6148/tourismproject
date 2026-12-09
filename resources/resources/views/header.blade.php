<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="{{ route('home') }}" aria-label="Elsewhere home">
            <span class="brand-mark" aria-hidden="true">e</span>
            <span>elsewhere<span class="brand-period">.</span></span>
        </a>

        <button
            class="nav-toggle"
            type="button"
            aria-expanded="false"
            aria-controls="primary-nav"
            aria-label="Open navigation"
        >
            <span></span><span></span>
        </button>

        <nav class="primary-nav" id="primary-nav" aria-label="Main navigation">
            <a
                class="{{ request()->routeIs('destinations.*') ? 'active' : '' }}"
                href="{{ route('destinations.index') }}"
                @if (request()->routeIs('destinations.*')) aria-current="page" @endif
            >Destinations</a>
            <a
                class="{{ request()->routeIs('trips.*') || request()->routeIs('reservations.*') ? 'active' : '' }}"
                href="{{ route('trips.index') }}"
                @if (request()->routeIs('trips.*') || request()->routeIs('reservations.*')) aria-current="page" @endif
            >Our trips</a>
            <a
                class="{{ request()->routeIs('about') ? 'active' : '' }}"
                href="{{ route('about') }}"
                @if (request()->routeIs('about')) aria-current="page" @endif
            >Our story</a>
            <a
                class="nav-contact {{ request()->routeIs('contact*') ? 'active' : '' }}"
                href="{{ route('contact') }}"
                @if (request()->routeIs('contact*')) aria-current="page" @endif
            >Let’s talk <span aria-hidden="true">↗</span></a>
        </nav>
    </div>
</header>
