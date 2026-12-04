@extends('layouts.app')
@section('title', 'Booking '.$booking->kode.' | AnimalStays')

@section('content')
<main id="main-content" class="py-4 py-lg-5">
<div class="container">
    <a href="{{ route('bookings.index') }}" class="btn btn-secondary mb-4">Back to my bookings</a>
    @include('customer.bookings._alerts')
    <p class="small fw-bold text-uppercase mb-4">My bookings</p>
    <h1>{{ ['pending' => 'A little getaway in the making.', 'confirmed' => 'A cozy stay to look forward to.', 'checked_in' => 'In caring hands.', 'completed' => 'A lovely little memory.', 'cancelled' => 'Booking cancelled.'][$booking->status] ?? 'Your booking details' }}</h1>
    <p class="mb-4">{{ ['pending' => 'Your booking is pending review by the team.', 'confirmed' => 'Your stay is confirmed. We look forward to welcoming your pet.', 'checked_in' => 'Your pet is checked in. The team is taking care of their stay.', 'completed' => 'This stay is complete. Ready for their next getaway?', 'cancelled' => 'Your booking is no longer active. You can make a new booking, subject to availability.'][$booking->status] ?? 'Follow the current status of your stay here.' }}</p>
    <div class="row"><div class="col-lg-8">
        <section class="border rounded-4 bg-white p-4 text-break">
            @include('customer.bookings._details')
            @if($booking->status === 'cancelled')
                <section class="border-top pt-4 mt-4" aria-labelledby="refund-heading">
                    <h3 class="as-h5" id="refund-heading">Cancellation record</h3>
                    <dl class="row mb-0">
                        <dt class="col-5">Cancelled on</dt><dd class="col-7">{{ $booking->dibatalkan_pada?->format('d M Y, H:i') ?? 'Not recorded' }}</dd>
                        <dt class="col-5">Refund eligibility</dt><dd class="col-7">{{ $booking->refund_persen !== null ? $booking->refund_persen.'%' : 'Not recorded' }}</dd>
                        <dt class="col-5">Recorded amount</dt><dd class="col-7">{{ $booking->jumlah_refund !== null ? 'Rp '.number_format($booking->jumlah_refund, 0, ',', '.') : 'Not recorded' }}</dd>
                    </dl>
                    <p class="small text-body-secondary">Applicable refund values are recorded; money is not transferred by this application. Please contact the team about any payment arrangements.</p>
                </section>
                <a href="{{ route('rooms.index') }}" class="btn btn-primary mt-3">Plan another stay</a>
            @elseif($booking->dapatDibatalkan())
                <a href="{{ route('bookings.confirmCancel', $booking->id) }}" class="btn btn-secondary mt-4">Cancel booking</a>
                <p class="small text-body-secondary mt-3 mb-0">Cancellation is available before check-in, while pending or confirmed.</p>
            @elseif($booking->status === 'completed')
                <a href="{{ route('bookings.create', array_filter(['room_id' => $booking->room_id, 'pet_id' => $booking->pet_id])) }}" class="btn btn-primary mt-4">Book another stay</a>
            @else
                <p class="small text-body-secondary mt-4 mb-0">Cancellation is no longer available once your pet is checked in.</p>
            @endif
        </section>
    </div></div>
</div>
</main>
@endsection
