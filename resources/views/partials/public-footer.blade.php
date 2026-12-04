<footer class="bg-white mt-auto">
    <div class="container py-4 py-lg-5 d-flex flex-column align-items-start gap-4">
        <a class="font-display fs-2 text-body-emphasis text-decoration-none" href="{{ route('home') }}">AnimalStays</a>
        <p class="text-body-secondary mb-0">A little comfort for them. A little peace of mind for you.</p>
        <nav aria-label="Footer navigation" class="nav flex-column flex-sm-row gap-3 gap-sm-4 small fw-bold">
            <a href="{{ route('rooms.index') }}">Our rooms</a>
            <a href="{{ route('home') }}#how-it-works">How it works</a>
            @guest
                <a href="{{ route('login') }}">Log in</a>
                @if(Route::has('register'))
                    <a href="{{ route('register') }}">Sign up</a>
                @endif
            @endguest
            @auth
                @if(auth()->user()->role === 'customer')
                    <a href="{{ route('pets.index') }}">My pets</a>
                    <a href="{{ route('bookings.index') }}">My bookings</a>
                @endif
            @endauth
        </nav>
        <small class="text-body-secondary">AnimalStays &middot; Pet hotel booking</small>
    </div>
</footer>
