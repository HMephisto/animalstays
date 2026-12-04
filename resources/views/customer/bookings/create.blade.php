@extends('layouts.app')
@section('title', 'Book a stay | AnimalStays')

@section('content')
<main id="main-content" class="py-4 py-lg-5">
<div class="container">
    <p class="small fw-bold text-uppercase mb-4">Plan their next little escape</p>
    <h1>Book a stay</h1>
    <p class="mb-4">1 · Choose your room &nbsp; 2 · Add your pet &nbsp; 3 · Confirm the details</p>
    @include('customer.bookings._alerts')
    @php
        $field = static function ($key, $default = '') {
            $value = old($key, $default);
            return is_scalar($value) ? (string) $value : '';
        };
        $reviewMatches = $field('room_id', $data['room_id'] ?? '') === (string) ($data['room_id'] ?? '')
            && $field('tgl_masuk', $data['tgl_masuk'] ?? '') === ($data['tgl_masuk'] ?? '')
            && $field('tgl_keluar', $data['tgl_keluar'] ?? '') === ($data['tgl_keluar'] ?? '');
    @endphp
    <div class="row g-4 align-items-start">
        <div class="col-lg-8">
            <section class="card rounded-4 p-4 text-break mb-4" aria-labelledby="stay-heading">
                <h2 class="as-h3 mb-4" id="stay-heading">Your room and dates</h2>
                @if($rooms->isEmpty())
                    <div class="alert alert-info">There are no rooms open for booking right now. Please check back soon.</div>
                @endif
                <form action="{{ route('bookings.create') }}" method="GET" class="vstack gap-3">
                    <div>
                        <label for="room_id" class="form-label">Room <span class="text-body-secondary">(required)</span></label>
                        <select id="room_id" name="room_id" class="form-select @error('room_id') is-invalid @enderror" required>
                            <option value="">Choose a room</option>
                            @foreach($rooms as $option)
                                <option value="{{ $option->id }}" @selected((string) $field('room_id', $data['room_id'] ?? '') === (string) $option->id)>{{ $option->nama }} · {{ $option->harga_format }} / night</option>
                            @endforeach
                        </select>
                        @error('room_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        @if($room && ! $room->aktif)<p class="text-danger mt-2 mb-0">Your selected room is no longer open for booking. Please choose another.</p>@endif
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="tgl_masuk" class="form-label">Check-in <span class="text-body-secondary">(required)</span></label>
                            <input type="date" id="tgl_masuk" name="tgl_masuk" value="{{ $field('tgl_masuk', $data['tgl_masuk'] ?? '') }}" min="{{ today()->toDateString() }}" max="{{ today()->addYear()->toDateString() }}" required class="form-control @error('tgl_masuk') is-invalid @enderror">
                            @error('tgl_masuk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-sm-6">
                            <label for="tgl_keluar" class="form-label">Check-out <span class="text-body-secondary">(required)</span></label>
                            <input type="date" id="tgl_keluar" name="tgl_keluar" value="{{ $field('tgl_keluar', $data['tgl_keluar'] ?? '') }}" min="{{ today()->addDay()->toDateString() }}" max="{{ today()->addYear()->toDateString() }}" required class="form-control @error('tgl_keluar') is-invalid @enderror">
                            @error('tgl_keluar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <p class="small text-body-secondary mb-0">Choose dates within the next year, up to 365 nights. Check-out must be after check-in.</p>
                    @if($field('pet_id', $data['pet_id'] ?? null))<input type="hidden" name="pet_id" value="{{ $field('pet_id', $data['pet_id'] ?? '') }}">@endif
                    <button type="submit" class="btn btn-secondary align-self-start" @disabled($rooms->isEmpty())>Check availability &amp; review price</button>
                </form>
            </section>
            <form method="POST" action="{{ route('bookings.store') }}" class="border rounded-4 bg-white p-4 text-break" id="booking-form">
                @csrf
                <input type="hidden" name="room_id" value="{{ $data['room_id'] ?? '' }}">
                <input type="hidden" name="tgl_masuk" value="{{ $data['tgl_masuk'] ?? '' }}">
                <input type="hidden" name="tgl_keluar" value="{{ $data['tgl_keluar'] ?? '' }}">
                <h2 class="as-h3 mb-3">Who’s staying?</h2>
                <p>Choose one of your cat or dog profiles for this stay.</p>
                @if($pets->isEmpty())
                    <div class="alert alert-info">You’ll need a pet profile before submitting a booking.</div>
                    <a href="{{ route('pets.create') }}" class="btn btn-primary mb-4">Add a pet profile</a>
                @else
                    <label for="pet_id" class="form-label">Pet <span class="text-body-secondary">(required)</span></label>
                    <select id="pet_id" name="pet_id" class="form-select @error('pet_id') is-invalid @enderror" required aria-describedby="pet-help">
                        <option value="">Choose your pet</option>
                        @foreach($pets as $pet)
                            <option value="{{ $pet->id }}" @selected((string) $field('pet_id', $data['pet_id'] ?? '') === (string) $pet->id)>{{ $pet->nama }} · {{ ['kucing' => 'Cat', 'anjing' => 'Dog'][$pet->jenis] ?? $pet->jenis }}</option>
                        @endforeach
                    </select>
                    @error('pet_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <p id="pet-help" class="small text-body-secondary mt-2">Their saved care profile stays linked to this booking.</p>
                    <a href="{{ route('pets.create') }}" class="btn btn-secondary mb-4">Add another pet profile</a>
                @endif
                <div class="mb-4">
                    <label for="catatan" class="form-label">Notes for this stay <span class="text-body-secondary">(optional)</span></label>
                    <textarea id="catatan" name="catatan" maxlength="2000" rows="4" class="form-control @error('catatan') is-invalid @enderror" aria-describedby="notes-help">{{ $field('catatan', $data['catatan'] ?? '') }}</textarea>
                    <p id="notes-help" class="small text-body-secondary mt-2 mb-0">Tell us about feeding, routines, or anything else the team should know. Maximum 2,000 characters.</p>
                    @error('catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <p class="small">By confirming, you submit a booking request. The team will review it before the stay is confirmed.</p>
                <button class="btn btn-primary w-100" type="submit" @disabled(! $available || ! $priceValid || ! $reviewMatches || $pets->isEmpty())>Confirm booking request</button>
                <p class="small text-body-secondary mt-3 mb-0">No online payment is collected. Availability and price are checked again when you submit.</p>
            </form>
        </div>
        <aside class="col-lg-4" aria-labelledby="summary-heading">
            <section class="card rounded-4 p-4 text-break">
                <h2 class="as-h3 mb-4" id="summary-heading">Your stay summary</h2>
                @if($room)
                    @if($room->foto_url)
                        <div class="ratio ratio-16x9 mb-3">
                            <img src="{{ $room->foto_url }}" alt="{{ $room->nama }}" class="w-100 h-100 object-fit-cover rounded-3">
                        </div>
                    @endif
                    <h3 class="as-h5">{{ $room->nama }}</h3>
                    <p>{{ $room->harga_format }} / night</p>
                @endif
                @if($total !== null)
                    <dl class="row">
                        <dt class="col-5">Check-in</dt><dd class="col-7">{{ \Carbon\Carbon::parse($data['tgl_masuk'])->format('d M Y') }}</dd>
                        <dt class="col-5">Check-out</dt><dd class="col-7">{{ \Carbon\Carbon::parse($data['tgl_keluar'])->format('d M Y') }}</dd>
                        <dt class="col-5">Duration</dt><dd class="col-7">{{ (int) \Carbon\Carbon::parse($data['tgl_masuk'])->diffInDays($data['tgl_keluar']) }} nights</dd>
                        @if($priceValid)<dt class="col-5">Total</dt><dd class="col-7 fw-bold">Rp {{ number_format($total, 0, ',', '.') }}</dd>@endif
                    </dl>
                    @if(! $priceValid)
                        <div class="alert alert-warning mb-0">The price for this stay is outside the supported range. Please contact the team.</div>
                    @elseif($available)
                        <div class="alert alert-success mb-0">Available for these dates. Choose your pet and confirm your request.</div>
                    @else
                        <div class="alert alert-warning mb-0">This room is unavailable for your selected dates. Try another room or change your dates.</div>
                    @endif
                @else
                    <p class="text-body-secondary mb-0">Choose your room and dates, then check availability to see your total before confirming.</p>
                @endif
            </section>
            <a href="{{ route('rooms.index') }}" class="btn btn-secondary w-100 mt-3">Explore rooms</a>
        </aside>
    </div>
</div>
</main>
@endsection
@push('scripts')
<script>
(() => {
    const form = document.getElementById('booking-form');
    ['room_id', 'tgl_masuk', 'tgl_keluar'].forEach(id => {
        document.getElementById(id).addEventListener('change', () => {
            const button = form.querySelector('button[type="submit"]');
            button.disabled = true;
            button.textContent = 'Review your new room and dates first';
        });
    });
    form.addEventListener('submit', () => {
        const button = form.querySelector('button[type="submit"]');
        button.disabled = true;
        button.setAttribute('aria-busy', 'true');
        button.textContent = 'Submitting request…';
    });
})();
</script>
@endpush
