@extends('layouts.app')
@section('title', 'My bookings | AnimalStays')

@section('content')
<main id="main-content" class="py-4 py-lg-5">
<div class="container">
    <p class="small fw-bold text-uppercase mb-4">Every little getaway</p>
    <div class="d-flex flex-wrap justify-content-between gap-3 align-items-start">
        <div><h1>My bookings</h1><p>Follow upcoming stays and look back on past ones.</p></div>
        <a href="{{ route('bookings.create') }}" class="btn btn-primary">Book a stay</a>
    </div>
    @include('customer.bookings._alerts')
    <nav class="nav nav-pills gap-2 my-4" aria-label="Booking filters">
        @foreach(['all' => 'All', 'upcoming' => 'Upcoming', 'past' => 'Past'] as $key => $label)
            <a class="nav-link {{ $filter === $key ? 'active' : '' }}" @if($filter === $key) aria-current="page" @endif href="{{ route('bookings.index', array_filter(['filter' => $key, 'status' => $status])) }}">{{ $label }}</a>
        @endforeach
    </nav>
    <form method="GET" action="{{ route('bookings.index') }}" class="d-flex flex-wrap align-items-end gap-3 mb-4">
        <input type="hidden" name="filter" value="{{ $filter }}">
        <div><label for="status" class="form-label">Booking status</label><select name="status" id="status" class="form-select">
            <option value="">All statuses</option>
            @foreach($statuses as $value => $label)<option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>@endforeach
        </select></div>
        <button class="btn btn-secondary">Apply filter</button>
    </form>
    <div class="vstack gap-4">
    @forelse($bookings as $booking)
        <article class="border rounded-4 bg-white p-4 text-break">
            <span class="badge {{ $booking->status_css }} mb-3">{{ $statuses[$booking->status] ?? $booking->status }}</span>
            <h2 class="as-h3">{{ $booking->kode }} · {{ $booking->pet?->nama ?? 'Pet profile unavailable' }}</h2>
            <p>{{ $booking->room?->nama ?? 'Room unavailable' }} · {{ $booking->tgl_masuk->format('d M Y') }} – {{ $booking->tgl_keluar->format('d M Y') }}</p>
            <p class="fw-bold">{{ $booking->total_format }}</p>
            <div class="d-flex flex-wrap gap-3">
                <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-primary" aria-label="View details for {{ $booking->kode }}">View details</a>
                @if($booking->dapatDibatalkan())<a href="{{ route('bookings.confirmCancel', $booking->id) }}" class="btn btn-secondary">Cancel booking</a>@endif
            </div>
        </article>
    @empty
        <section class="border rounded-4 bg-white p-4 py-5 text-center text-break">
            <h2 class="as-h2">No stays to show just yet.</h2>
            <p>{{ $filter === 'all' && ! $status ? 'A cozy little getaway starts with choosing a room.' : 'No bookings match these filters. Try another view or plan a new stay.' }}</p>
            <a href="{{ route('rooms.index') }}" class="btn btn-primary">Explore rooms</a>
            @if($filter !== 'all' || $status)<a href="{{ route('bookings.index') }}" class="btn btn-secondary">Clear filters</a>@endif
        </section>
    @endforelse
    </div>
    <div class="mt-4">{{ $bookings->links() }}</div>
</div>
</main>
@endsection
