@extends('layouts.app')

@section('title', 'Our rooms | AnimalStays')
@section('description', 'Explore our pet hotel rooms, compare facilities, and choose your dates to check availability and nightly prices.')

@section('content')
    @php($dateQuery = $checkIn && $checkOut ? ['tgl_masuk' => $checkIn, 'tgl_keluar' => $checkOut] : [])
    <main id="main-content" class="container py-4 py-lg-5">
        <header class="mb-4">
            <p class="small fw-bold text-uppercase text-primary-emphasis mb-3">A room for every personality</p>
            <h1>Find their cozy corner.</h1>
            <p class="text-body-secondary mb-0">Choose your dates to see availability. Prices are per night, for one cat or dog.</p>
        </header>

        <section id="availability" class="border rounded-4 bg-white p-4 mb-4" aria-labelledby="availability-heading">
            <h2 id="availability-heading" class="as-h5 mb-3">Plan their stay</h2>
            <form method="GET" action="{{ route('rooms.index') }}#room-results">
                @include('rooms.partials.date-fields')
            </form>
        </section>

        <section id="room-results" aria-labelledby="room-results-heading">
            <h2 id="room-results-heading" class="visually-hidden">Our rooms and availability</h2>
            @if($checkIn && $checkOut)
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 border rounded-4 p-3 mb-4" role="status">
                    <p class="mb-0">{{ \Carbon\Carbon::parse($checkIn)->format('d M Y') }} &ndash;
                        {{ \Carbon\Carbon::parse($checkOut)->format('d M Y') }}
                        &middot; {{ $nights }} {{ $nights === 1 ? 'night' : 'nights' }}</p>
                    <a href="{{ route('rooms.index') }}">Clear dates</a>
                </div>
            @else
                <p class="text-body-secondary mb-4">Browse our rooms below. Select dates to see availability and your stay total.</p>
            @endif

            @if($allUnavailable)
                <div class="border rounded-4 p-4 p-lg-5 text-center mb-4" role="status">
                    <h3 class="as-h4">No room for these dates.</h3>
                    <p>All rooms are fully booked for this stay. Try different dates to find a cozy corner.</p>
                    <a href="#availability" class="btn btn-secondary">Change dates</a>
                </div>
            @endif

            <div class="row g-4">
                @forelse($rooms as $room)
                    @php($stay = $availability[$room->id] ?? null)
                    <div class="col-12 col-md-6 col-xl-4">
                        <article class="card rounded-4 h-100" aria-labelledby="room-{{ $room->id }}">
                            <div class="card-body p-4 text-break d-flex flex-column gap-3">
                                @include('rooms.partials.photo', ['photo' => $photos[$room->id] ?? null])
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <h3 id="room-{{ $room->id }}" class="card-title as-h4">{{ $room->nama }}</h3>
                                    @if($stay !== null)
                                        <span class="badge {{ $stay['remaining'] > 0 ? 'as-status-available' : 'as-status-unavailable' }}">
                                            {{ $stay['remaining'] > 0 ? 'Available' : 'Fully booked' }}
                                        </span>
                                    @elseif($room->kuota < 1)
                                        <span class="badge as-status-unavailable">Unavailable</span>
                                    @endif
                                </div>
                                <p class="text-body-secondary as-body-sm mb-0">{{ $room->deskripsi ?: 'Explore the facilities and nightly rate for this room.' }}</p>
                                <p class="mb-0"><strong class="fs-4">{{ $room->harga_format }}</strong> <span class="text-body-secondary">/ night</span></p>
                                <ul class="vstack gap-2 ps-3 mb-0">
                                    @forelse($room->fasilitas ?? [] as $facility)
                                        <li>{{ $facility }}</li>
                                    @empty
                                        <li>Facility details will be added soon.</li>
                                    @endforelse
                                </ul>
                                @if($stay !== null)
                                    <p class="as-body-sm mb-0">
                                        <strong>Rp {{ number_format($stay['total'], 0, ',', '.') }}</strong> for {{ $nights }} {{ $nights === 1 ? 'night' : 'nights' }}.<br>
                                        <span class="text-body-secondary">{{ $stay['remaining'] > 0 ? $stay['remaining'] . ' available for these dates.' : 'Try different dates for this room.' }}</span>
                                    </p>
                                @endif
                                <div class="d-grid gap-2 mt-auto">
                                    <a href="{{ route('rooms.show', array_merge(['room' => $room->slug], $dateQuery)) }}" class="btn btn-primary"
                                       aria-label="View {{ $room->nama }} room details">View room details</a>
                                    @if($stay !== null && $stay['remaining'] === 0)
                                        <a href="#availability" class="btn btn-secondary">Change dates</a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="border rounded-4 p-4 p-lg-5 text-center" role="status">
                            <h3 class="as-h4">Our rooms are getting ready.</h3>
                            <p>No rooms are available to browse right now. Please check back soon.</p>
                            <a href="{{ route('home') }}" class="btn btn-secondary">Back to home</a>
                        </div>
                    </div>
                @endforelse
            </div>
        </section>
    </main>
@endsection
