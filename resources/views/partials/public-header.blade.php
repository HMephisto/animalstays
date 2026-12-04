<a class="visually-hidden-focusable d-inline-block p-3 bg-white" href="#main-content">Skip to content</a>

<header class="bg-white">
    <nav class="navbar navbar-expand-xl py-3" aria-label="Main navigation">
        <div class="container">
        <a class="navbar-brand font-display fs-2 text-body-emphasis" href="{{ route('home') }}">AnimalStays</a>
        <button class="navbar-toggler btn btn-secondary" type="button"
                data-bs-toggle="collapse" data-bs-target="#public-navigation"
                aria-controls="public-navigation" aria-expanded="false" aria-label="Toggle navigation">
            Menu
        </button>

        <div class="collapse navbar-collapse pt-3 pt-xl-0" id="public-navigation">
            <ul class="navbar-nav nav-pills mx-xl-auto gap-2 mb-3 mb-xl-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('rooms.*') ? 'active' : '' }}"
                       href="{{ route('rooms.index') }}" @if(request()->routeIs('rooms.*')) aria-current="page" @endif>Our rooms</a>
                </li>
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#how-it-works">How it works</a></li>
                @endguest
                @auth
                    @if(auth()->user()->role === 'customer')
                        <li class="nav-item">
                            <a
                                href="{{ route('pets.index') }}"
                                class="nav-link {{ request()->routeIs('pets.*') ? 'active' : '' }}"
                                @if(request()->routeIs('pets.*'))
                                    aria-current="page"
                                @endif
                            >
                                My pets
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('bookings.*') ? 'active' : '' }}"
                               href="{{ route('bookings.index') }}"
                               @if(request()->routeIs('bookings.*')) aria-current="page" @endif>My bookings</a>
                        </li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex flex-wrap align-items-center gap-3">
                @auth
                    <span class="small text-body-secondary text-break">Hi, {{ auth()->user()->name }}</span>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Dashboard</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-primary">Log out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary">Log in</a>
                    @if(Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary">Sign up</a>
                    @endif
                @endauth
            </div>
        </div>
        </div>
    </nav>
</header>
