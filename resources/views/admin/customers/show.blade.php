@extends('layouts.admin')

@section('title', $customer->name)

@section('content')
    @php
        $jenisHewan = ['kucing' => 'Cat', 'anjing' => 'Dog'];
        $kelamin = ['jantan' => 'Male', 'betina' => 'Female'];
    @endphp

    <div class="mb-4">
        <nav aria-label="Page navigation" class="d-flex align-items-center gap-2 mb-3">
            <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary btn-sm">&larr; All customers</a>
            <span class="as-body-sm text-body-secondary">/ {{ $customer->name }}</span>
        </nav>

        <div class="d-flex align-items-center gap-3">
            <span class="as-avatar" aria-hidden="true">{{ strtoupper(mb_substr($customer->name, 0, 1)) }}</span>
            <div>
                <h1 class="h3 as-admin-heading mb-0">{{ $customer->name }}</h1>
                <p class="text-body-secondary mb-0">Customer since {{ $customer->created_at->translatedFormat('d F Y') }}</p>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        {{-- Contact details --}}
        <div class="col-lg-4">
            <section class="card admin-card h-100">
                <div class="card-header">
                    <h2 class="h5 as-admin-heading mb-0">Contact</h2>
                </div>
                <div class="card-body p-4">
                    <dl class="mb-0">
                        <dt class="as-label-sm mb-1">Email</dt>
                        <dd>{{ $customer->email }}</dd>

                        <dt class="as-label-sm mb-1">Phone</dt>
                        <dd>{{ $customer->no_hp ?: 'No phone number on file' }}</dd>

                        <dt class="as-label-sm mb-1">Total bookings</dt>
                        <dd class="mb-0">{{ $customer->bookings->count() }}</dd>
                    </dl>
                </div>
            </section>
        </div>

        {{-- Pets --}}
        <div class="col-lg-8">
            <section class="card admin-card h-100" aria-labelledby="judul-hewan">
                <div class="card-header">
                    <h2 class="h5 as-admin-heading mb-0" id="judul-hewan">
                        Pets ({{ $customer->pets->count() }})
                    </h2>
                </div>
                <div class="card-body p-4">
                    @if ($customer->pets->isEmpty())
                        <p class="text-body-secondary mb-0">This customer hasn't added any pets yet.</p>
                    @else
                        <div class="row g-3">
                            @foreach ($customer->pets as $pet)
                                <div class="col-md-6">
                                    <article class="card as-pet-card h-100">
                                        <div class="as-pet-card__profile">
                                            <span class="as-avatar" aria-hidden="true">{{ strtoupper(mb_substr($pet->nama, 0, 1)) }}</span>
                                            <div>
                                                <h3 class="h6 as-admin-heading mb-0">{{ $pet->nama }}</h3>
                                                <div class="as-body-sm text-body-secondary">
                                                    {{ $jenisHewan[$pet->jenis] ?? ucfirst($pet->jenis) }}@if ($pet->ras) · {{ $pet->ras }}@endif
                                                </div>
                                            </div>
                                        </div>

                                        <dl class="row g-2 mb-0 as-body-sm">
                                            <dt class="col-5 text-body-secondary fw-normal">Sex</dt>
                                            <dd class="col-7 mb-0">{{ $kelamin[$pet->jenis_kelamin] ?? '-' }}</dd>

                                            <dt class="col-5 text-body-secondary fw-normal">Weight</dt>
                                            <dd class="col-7 mb-0">{{ $pet->berat ? $pet->berat . ' kg' : '-' }}</dd>

                                            <dt class="col-5 text-body-secondary fw-normal">Stays</dt>
                                            <dd class="col-7 mb-0">{{ $pet->bookings_count }}</dd>

                                            <dt class="col-5 text-body-secondary fw-normal">Notes</dt>
                                            <dd class="col-7 mb-0">{{ $pet->catatan ?: '-' }}</dd>
                                        </dl>
                                    </article>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        </div>
    </div>

    {{-- Booking history --}}
    <section class="card admin-card" aria-labelledby="judul-riwayat">
        <div class="card-header">
            <h2 class="h5 as-admin-heading mb-0" id="judul-riwayat">Booking history</h2>
        </div>

        @if ($customer->bookings->isEmpty())
            <div class="card-body text-body-secondary">This customer has no bookings yet.</div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0 as-bookings-table">
                    <thead>
                        <tr>
                            <th scope="col">Booking</th>
                            <th scope="col">Pet</th>
                            <th scope="col">Room</th>
                            <th scope="col">Stay dates</th>
                            <th scope="col">Total</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customer->bookings as $booking)
                            <tr>
                                <td class="fw-bold">
                                    <a href="{{ route('admin.bookings.show', $booking) }}">{{ $booking->kode }}</a>
                                </td>
                                <td>{{ $booking->pet->nama }}</td>
                                <td>{{ $booking->room->nama }}</td>
                                <td>{{ $booking->rentang_tanggal }}</td>
                                <td class="fw-bold">{{ $booking->total_format }}</td>
                                <td><span class="badge {{ $booking->status_css }}">{{ $booking->status_label }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection