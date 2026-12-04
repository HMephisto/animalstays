@extends('layouts.app')
@section('title', 'Cancel booking | AnimalStays')

@section('content')
<main id="main-content" class="py-4 py-lg-5">
<div class="container">
    @include('customer.bookings._alerts')
    <div class="row"><div class="col-lg-7">
        <section class="card rounded-4 p-4 text-break">
            <h1>Cancel {{ $booking->pet?->nama ?? 'your pet' }}’s stay?</h1>
            <p class="fw-bold">{{ $booking->kode }} · {{ $booking->room?->nama ?? 'Room unavailable' }}</p>
            <p>{{ $booking->tgl_masuk->format('d M Y') }} – {{ $booking->tgl_keluar->format('d M Y') }} · {{ $booking->total_format }}</p>
            <p>Cancelling releases the reserved space. You can make a new booking later, subject to availability.</p>
            <h2 class="as-h4 mt-4">Cancellation policy</h2>
            <p class="small text-body-secondary">Based on the number of days before check-in:</p>
            <dl class="row">
                <dt class="col-8">More than 14 days</dt><dd class="col-4">100%</dd>
                <dt class="col-8">7–14 days</dt><dd class="col-4">75%</dd>
                <dt class="col-8">3–6 days</dt><dd class="col-4">50%</dd>
                <dt class="col-8">2 days or fewer</dt><dd class="col-4">0%</dd>
            </dl>
            <div class="alert alert-info">Estimated refund eligibility today: <strong>{{ $refundPercent }}% · Rp {{ number_format($refundAmount, 0, ',', '.') }}</strong>. The final value is calculated when you cancel.</div>
            <p class="small text-body-secondary">The application calculates refund eligibility at cancellation. No online payment or automatic refund transfer is performed.</p>
            <div class="vstack gap-3 mt-4">
                <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-secondary">Keep booking</a>
                <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-danger w-100">Yes, cancel booking</button>
                </form>
            </div>
        </section>
    </div></div>
</div>
</main>
@endsection
