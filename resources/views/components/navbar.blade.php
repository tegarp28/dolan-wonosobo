<nav class="navbar navbar-expand-md bg-white py-3">
    <div class="container">
        <a class="navbar-brand brand" href="{{ route('home') }}">Dolan Wonosobo</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="menu">
            <ul class="navbar-nav gap-md-3">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('places.wisata') || request()->route('place')?->category?->slug === 'wisata' ? 'active' : '' }}" href="{{ route('places.wisata') }}">Wisata</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('places.kuliner') || request()->route('place')?->category?->slug === 'kuliner' ? 'active' : '' }}" href="{{ route('places.kuliner') }}">Kuliner</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('events.*', 'cultures.*') ? 'active' : '' }}" href="{{ route('events.index') }}">Event dan Budaya</a></li>
            </ul>
        </div>
    </div>
</nav>
