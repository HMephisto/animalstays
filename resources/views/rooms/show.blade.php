@extends('layouts.app')

@section('title', $room->nama . ' | AnimalStays')
@section('description', 'Explore ' . $room->nama . ', view its facilities and nightly rate, and check availability for your pet’s stay.')

@section('content')
    @php($dateQuery = $checkIn && $checkOut ? ['tgl_masuk' => $checkIn, 'tgl_keluar' => $checkOut] : [])
    <main id="main-content" class="container py-4 py-lg-5">
        <a href="{{ route('rooms.index', $dateQuery) }}" class="btn btn-secondary mb-4">Back to rooms</a>
        <header class="mb-4 text-break">
            <p class="small fw-bold text-uppercase text-primary-emphasis mb-3">Our rooms / {{ $room->nama }}</p>
            <h1>Their own little retreat.</h1>
            <p class="text-body-secondary mb-0">Explore {{ $room->nama }} and plan their next stay.</p>
        </header>

        <div class="row g-4 g-lg-5">
            <section class="col-12 col-lg-7 text-break" aria-labelledby="room-heading">
                <div class="mb-4">
                    @include('rooms.partials.photo')
                </div>
                <h2 id="room-heading" class="as-h3">{{ $room->nama }}</h2>
                <p class="text-body-secondary">{!! nl2br(e($room->deskripsi ?: 'A space of their own. Check the facilities below and choose your dates to plan their stay.')) !!}</p>
                <div class="card p-4 my-4">
                    <h3 class="as-h5 mb-3">Room facilities</h3>
                    <ul class="vstack gap-2 ps-3 mb-0">
                        @forelse($room->fasilitas ?? [] as $facility)
                            <li>{{ $facility }}</li>
                        @empty
                            <li>Facility details will be added soon.</li>
                        @endforelse
                    </ul>
                </div>
                <h3 class="as-h5">Before you book</h3>
                <p class="text-body-secondary mb-0">One booking is for one cat or dog. Availability is checked again when you confirm. Share your pet’s routine and any care notes during booking.</p>
            </section>

            <aside class="col-12 col-lg-5" aria-labelledby="booking-heading">
                <section id="availability" class="border rounded-4 bg-white p-4">
                    <h2 id="booking-heading" class="as-h4 mb-2">Plan their stay</h2>
                    <p class="mb-4"><strong class="fs-4">{{ $room->harga_format }}</strong> <span class="text-body-secondary">/ night</span></p>
                    <form method="GET" action="{{ route('rooms.show', ['room' => $room->slug]) }}#availability" class="mb-4">
                        @include('rooms.partials.date-fields', ['stacked' => true])
                    </form>

                    @if($remaining !== null)
                        <div class="border rounded-3 p-3 vstack gap-3 mb-3" role="status" aria-label="Price for checked dates">
                            <p class="as-body-sm mb-0">Checked dates: {{ \Carbon\Carbon::parse($checkIn)->format('d M Y') }} &ndash; {{ \Carbon\Carbon::parse($checkOut)->format('d M Y') }}</p>
                            <div class="d-flex flex-wrap justify-content-between gap-2">
                                <span>{{ $room->harga_format }} &times; {{ $nights }} {{ $nights === 1 ? 'night' : 'nights' }}</span>
                            </div>
                            <div class="d-flex flex-wrap justify-content-between gap-2 border-top pt-3">
                                <span>Stay total</span>
                                <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                            </div>
                            @if($remaining > 0)
                                <p class="as-body-sm mb-0">{{ $remaining }} {{ $remaining === 1 ? 'room' : 'rooms' }} available for these dates.</p>
                            @endif
                        </div>
                    @endif

                    @if($remaining === 0 || $room->kuota < 1)
                        <div class="border rounded-4 p-4 text-center mb-3" role="status">
                            <h3 class="as-h5">No room for {{ $remaining === 0 ? 'these dates' : 'booking right now' }}.</h3>
                            <p>{{ $room->nama }} is unavailable. {{ $remaining === 0 ? 'Try different dates or choose another room.' : 'Please choose another room or check back later.' }}</p>
                            <a href="{{ route('rooms.index', $dateQuery) }}" class="btn btn-secondary">Explore other rooms</a>
                        </div>
                    @endif

                    @if($isAdmin)
                        <p class="as-body-sm text-body-secondary mb-0">You are browsing as an administrator. Booking is available to customer accounts only.</p>
                    @elseif($remaining !== null && $remaining > 0)
                        <a href="{{ route('bookings.create', array_merge(['room_id' => $room->id], $dateQuery)) }}" class="btn btn-primary w-100">Book {{ $room->nama }} room</a>
                        <p class="as-body-sm text-body-secondary mt-3 mb-0">Continue with the checked dates shown above. If you change the dates, check availability again first.</p>
                        @guest
                            <p class="as-body-sm text-body-secondary mt-2 mb-0">You’ll be asked to log in before continuing.</p>
                        @endguest
                    @elseif($remaining === null && $room->kuota > 0)
                        <p class="as-body-sm text-body-secondary mb-0">Choose your dates and check availability to see your total and continue to booking.</p>
                    @endif
                    @if($checkIn && $checkOut)
                        <a href="{{ route('rooms.show', ['room' => $room->slug]) }}#availability" class="d-inline-block mt-3">Clear dates</a>
                    @endif
                </section>
            </aside>
        </div>
    </main>
@endsection
