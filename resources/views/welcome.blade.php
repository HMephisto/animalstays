@extends('layouts.app')

@section('title', 'AnimalStays | A little getaway for your pet')

@section('content')
    @php
        $checkInValue = old('tgl_masuk', $checkIn);
        $checkOutValue = old('tgl_keluar', $checkOut);
        $checkInValue = is_string($checkInValue) ? $checkInValue : '';
        $checkOutValue = is_string($checkOutValue) ? $checkOutValue : '';
        $today = now()->toDateString();
        $lastDate = now()->addYear()->toDateString();
    @endphp

    <main id="main-content" class="container py-4 py-lg-5 d-flex flex-column gap-5 flex-grow-1 text-break">
        <section class="bg-antique rounded-4 p-4 p-lg-5" aria-labelledby="hero-heading">
            <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-12 col-lg-6 d-flex flex-column align-items-start gap-4">
                <p class="small fw-bold text-uppercase text-primary-emphasis mb-0">A home away from home</p>
                <h1 id="hero-heading" class="display-5 font-display mb-0">A little getaway.<br>Just for your pet.</h1>
                <p class="lead text-body-secondary mb-0">You make the plans. We’ll make them feel at home. Discover cozy rooms, daily care, and a stay that fits your little companion.</p>
                <div class="d-flex flex-column flex-sm-row flex-wrap gap-3">
                    <a href="#rooms" class="btn btn-primary btn-lg">Find a room</a>
                    <a href="#how-it-works" class="btn btn-secondary btn-lg">How it works</a>
                </div>
                @if($minPrice !== null)
                    <p class="small text-body-secondary mb-0">Cozy stays &middot; From Rp {{ number_format($minPrice, 0, ',', '.') }} / night</p>
                @else
                    <p class="small text-body-secondary mb-0">A little comfort for your favorite companion.</p>
                @endif
            </div>
            <div class="col-12 col-lg-6">
            <div class="ratio ratio-4x3">
            <img class="w-100 h-100 object-fit-cover rounded-4" src="{{ asset('images/home-hero.webp') }}"
                 alt="Black cat with bright eyes tilting its head"
                 width="650" height="433" fetchpriority="high" decoding="async">
            </div>
            </div>
            </div>
        </section>

        <section id="availability" class="card card-body p-4" aria-labelledby="search-heading">
            <div class="mb-4">
                <h2 id="search-heading" class="h4">Plan their little escape</h2>
                <p class="small text-body-secondary mb-0">Browse first. Choose your dates to check room availability.</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <p class="alert-heading">Please check your dates.</p>
                    <ul class="mb-0">
                        @foreach($errors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="GET" action="{{ route('home') }}#rooms" class="row g-4 align-items-start" data-date-search>
                <div class="col-12 col-md-6 col-lg-4">
                    <label class="form-label" for="tgl_masuk">Check-in</label>
                    <input type="date" class="form-control @error('tgl_masuk') is-invalid @enderror"
                           id="tgl_masuk" name="tgl_masuk" value="{{ $checkInValue }}"
                           min="{{ $today }}" max="{{ $lastDate }}" required
                           aria-describedby="check-in-help @error('tgl_masuk') check-in-error @enderror"
                           @error('tgl_masuk') aria-invalid="true" @enderror>
                    <div id="check-in-help" class="form-text">First night of their stay</div>
                    @error('tgl_masuk')<div id="check-in-error" class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <label class="form-label" for="tgl_keluar">Check-out</label>
                    <input type="date" class="form-control @error('tgl_keluar') is-invalid @enderror"
                           id="tgl_keluar" name="tgl_keluar" value="{{ $checkOutValue }}"
                           min="{{ $today }}" max="{{ $lastDate }}" required
                           aria-describedby="check-out-help @error('tgl_keluar') check-out-error @enderror"
                           @error('tgl_keluar') aria-invalid="true" @enderror>
                    <div id="check-out-help" class="form-text">Departure day</div>
                    @error('tgl_keluar')<div id="check-out-error" class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-lg-4 d-flex flex-column gap-2">
                    <div class="form-label d-none d-lg-block" aria-hidden="true">&nbsp;</div>
                    <button type="submit" class="btn btn-primary btn-lg w-100">Check availability</button>
                    <p class="small text-body-secondary mb-0">Availability depends on your dates.</p>
                </div>
            </form>
        </section>

        <section class="row g-4 g-lg-5 align-items-center" aria-labelledby="care-heading">
            <div class="col-12 col-lg-6">
            <div class="ratio ratio-1x1">
            <img class="w-100 h-100 object-fit-cover rounded-4" src="{{ asset('images/home-care.webp') }}"
                 alt="A cream-colored cat and a brown tabby sitting together outdoors"
                 width="1600" height="1054" loading="lazy" decoding="async">
            </div>
            </div>
            <div class="col-12 col-lg-6 d-flex flex-column gap-4">
                <div>
                    <p class="small fw-bold text-uppercase text-primary-emphasis mb-3">Small details. Happy pets.</p>
                    <h2 id="care-heading">Their routine, with a little extra care.</h2>
                </div>
                <div class="d-flex flex-column gap-4">
                    <div class="d-flex align-items-start gap-3">
                        <span class="d-inline-flex align-items-center justify-content-center flex-shrink-0 p-3 text-primary-emphasis bg-selected rounded"><x-care-icon name="house" /></span>
                        <div>
                            <h3 class="h5">A space of their own</h3>
                            <p>Air-conditioned rooms and thoughtful daily care help your pet settle into a comfortable routine.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <span class="d-inline-flex align-items-center justify-content-center flex-shrink-0 p-3 text-primary-emphasis bg-selected rounded"><x-care-icon name="heart-handshake" /></span>
                        <div>
                            <h3 class="h5">Good food. Good company.</h3>
                            <p>Three meals a day, snacks, and playtime keep their days familiar, balanced, and full of little joys.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <span class="d-inline-flex align-items-center justify-content-center flex-shrink-0 p-3 text-primary-emphasis bg-selected rounded"><x-care-icon name="camera" /></span>
                        <div>
                            <h3 class="h5">A little reassurance</h3>
                            <p>Room CCTV comes with Regular. Choose Deluxe or VVIC for a personal CCTV option.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="rooms" class="d-flex flex-column gap-4" aria-labelledby="rooms-heading">
            <div>
                <p class="small fw-bold text-uppercase text-primary-emphasis mb-3">Pick their kind of cozy</p>
                <h2 id="rooms-heading">A room for every little personality.</h2>
                <p class="text-body-secondary mb-0">The same thoughtful care, with a little more room to indulge. Prices are per night.</p>
            </div>

            @if($checkIn && $checkOut)
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-4 bg-selected rounded" role="status">
                    <p class="mb-0">Showing availability for <strong>{{ \Carbon\Carbon::parse($checkIn)->format('d M Y') }}</strong>
                        to <strong>{{ \Carbon\Carbon::parse($checkOut)->format('d M Y') }}</strong>
                        &middot; {{ $nights }} {{ $nights === 1 ? 'night' : 'nights' }}.</p>
                    <a href="{{ route('home') }}#rooms">Clear dates</a>
                </div>
            @endif

            <div class="row g-4">
                @forelse($rooms as $room)
                    @php($stay = $availability[$room->id] ?? null)
                    <div class="col-12 col-md-6 col-xl-4">
                    <article class="card h-100" aria-labelledby="room-{{ $room->id }}">
                        <div class="card-body p-4 d-flex flex-column gap-3">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <span class="small text-body-secondary">PET HOTEL</span>
                                @if($stay !== null)
                                    <span class="badge {{ $stay['remaining'] > 0 ? 'as-status-available' : 'as-status-unavailable' }}">
                                        {{ $stay['remaining'] > 0 ? 'Available' : 'Fully booked' }}
                                    </span>
                                @endif
                            </div>
                            <h3 class="card-title h4" id="room-{{ $room->id }}">{{ $room->nama }}</h3>
                            <p class="small text-body-secondary mb-0">{{ $room->deskripsi ?: 'Explore this room’s facilities and nightly rate.' }}</p>
                            <p class="d-flex flex-wrap align-items-baseline gap-2 mb-0">
                                <strong class="fs-4">{{ $room->harga_format }}</strong>
                                <span class="small text-body-secondary">/ night</span>
                            </p>
                            <ul class="list-unstyled d-flex flex-column gap-2 small text-body-secondary mb-0">
                                @foreach(array_slice($room->fasilitas ?? [], 0, 3) as $facility)
                                    <li>{{ $facility }}</li>
                                @endforeach
                            </ul>
                            @if($stay !== null)
                                <p class="small text-body-secondary mb-0">
                                    @if($stay['remaining'] > 0)
                                        {{ $stay['remaining'] }} {{ $stay['remaining'] === 1 ? 'room' : 'rooms' }} available for these dates.<br>
                                        <strong>Rp {{ number_format($stay['total'], 0, ',', '.') }}</strong> for {{ $nights }} {{ $nights === 1 ? 'night' : 'nights' }}.
                                    @else
                                        Try different dates for this room.
                                    @endif
                                </p>
                            @endif
                            <div class="d-grid gap-3 mt-auto">
                                <a class="btn btn-primary"
                                   href="{{ route('rooms.show', array_merge(['room' => $room->slug], $checkIn && $checkOut ? ['tgl_masuk' => $checkIn, 'tgl_keluar' => $checkOut] : [])) }}"
                                   aria-label="View room details for {{ $room->nama }}">View room details</a>
                                <a href="#availability" class="btn btn-secondary">{{ $stay !== null ? 'Change dates' : 'Check dates' }}</a>
                            </div>
                        </div>
                    </article>
                    </div>
                @empty
                    <div class="col-12">
                    <div class="card card-body p-4 bg-antique" role="status">
                        <h3 class="h5">Our rooms are getting ready.</h3>
                        <p>Please check back soon for available room options.</p>
                    </div>
                    </div>
                @endforelse
            </div>
            @if($rooms->isNotEmpty())
                <p class="small text-body-secondary mb-0">Choose your dates to confirm availability. See each room’s details for its complete facilities.</p>
            @endif
        </section>

        <section id="how-it-works" class="bg-selected rounded-4 p-4 p-lg-5 d-flex flex-column gap-4" aria-labelledby="how-heading">
            <div>
                <p class="small fw-bold text-uppercase text-primary-emphasis mb-3">A simple start to a lovely stay</p>
                <h2 id="how-heading">From your plans to their purrs.</h2>
            </div>
            <ol class="row g-4 list-unstyled mb-0">
                <li class="col-12 col-md-4"><span class="d-block mb-3 font-display fs-2 text-primary-emphasis" aria-hidden="true">01</span>
                    <h3 class="h5">Find their room</h3>
                    <p>Choose your dates and compare Regular, Deluxe, and VVIC rooms.</p></li>
                <li class="col-12 col-md-4"><span class="d-block mb-3 font-display fs-2 text-primary-emphasis" aria-hidden="true">02</span>
                    <h3 class="h5">Tell us about your pet</h3>
                    <p>Create an account, add your pet’s profile, and share any care notes.</p></li>
                <li class="col-12 col-md-4"><span class="d-block mb-3 font-display fs-2 text-primary-emphasis" aria-hidden="true">03</span>
                    <h3 class="h5">Book, then breathe easy</h3>
                    <p>Submit your booking and follow its confirmation in My bookings.</p></li>
            </ol>
            <p class="small text-body-secondary mb-0">Browse rooms as a guest. Sign in to choose your pet, submit a booking, and follow its status in My bookings.</p>
        </section>

        <section class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-4 p-4 bg-antique rounded-4" aria-labelledby="closing-heading">
            <div>
                <h2 id="closing-heading">Their next cozy stay starts here.</h2>
                <p class="text-body-secondary mb-0">Find a room that feels just right for your pet.</p>
            </div>
            <a href="{{ route('rooms.index') }}" class="btn btn-primary btn-lg flex-shrink-0">Find a room</a>
        </section>
    </main>

    @foreach($rooms as $room)
        <div class="modal fade" id="room-details-{{ $room->id }}" tabindex="-1"
             aria-labelledby="room-details-title-{{ $room->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title" id="room-details-title-{{ $room->id }}">{{ $room->nama }}</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close room details"></button>
                    </div>
                    <div class="modal-body">
                        @if($room->foto_url)
                            <img src="{{ $room->foto_url }}" alt="{{ $room->nama }} room" class="img-fluid rounded mb-4" loading="lazy">
                        @endif
                        <p>{{ $room->deskripsi }}</p>
                        <p><strong>{{ $room->harga_format }}</strong> / night</p>
                        <h3 class="h6">Included facilities</h3>
                        <ul class="list-unstyled d-flex flex-column gap-2 small text-body-secondary mb-0">
                            @forelse($room->fasilitas ?? [] as $facility)
                                <li>{{ $facility }}</li>
                            @empty
                                <li>Facility details will be added soon.</li>
                            @endforelse
                        </ul>
                        <p class="small text-body-secondary mb-0">Select dates on the room page, then sign in to book a stay for your pet.</p>
                    </div>
                    <div class="modal-footer">
                        <a href="{{ route('rooms.show', ['room' => $room->slug]) }}" class="btn btn-primary">View room and book</a>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection