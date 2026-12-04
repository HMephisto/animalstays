@extends('layouts.app')
@section('title', 'Booking submitted | AnimalStays')

@section('content')
<main id="main-content" class="py-4 py-lg-5">
<div class="container">
    <p class="small fw-bold text-uppercase mb-4">All set — request received</p>
    <h1>A cozy stay is on its way.</h1>
    <p class="mb-4">Your booking request has been submitted. It is pending review by the team.</p>
    <div class="row"><div class="col-lg-8">
        <section class="border rounded-4 bg-white p-4 text-break mb-4">
            @include('customer.bookings._details')
            <div class="d-flex flex-wrap gap-3 mt-4">
                <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-primary">View booking details</a>
                <a href="{{ route('bookings.index') }}" class="btn btn-secondary">My bookings</a>
            </div>
        </section>
        <p class="text-body-secondary">No online payment is collected in this application. Check My bookings for status updates.</p>
    </div></div>
</div>
</main>
@endsection
