@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    @php $adaDetail = Route::has('admin.bookings.show'); @endphp

    <div class="mb-4">
        <h1 class="h3 as-admin-heading mb-1">Dashboard</h1>
        <p class="text-body-secondary mb-0">Operational Summary, {{ now()->translatedFormat('l, d F Y') }}</p>
    </div>

    {{-- Kartu ringkasan --}}
    <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
        <div class="col">
            <div class="card admin-stat h-100">
                <div class="card-body">
                    <div class="admin-stat__label">Today's Check-ins</div>
                    <div class="admin-stat__value">{{ $bookingHariIni->count() }}</div>
                    <div class="admin-stat__hint">Today's check-in schedule</div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card admin-stat h-100">
                <div class="card-body">
                    <div class="admin-stat__label">Pets Staying</div>
                    <div class="admin-stat__value">{{ $sedangMenginap->count() }}</div>
                    <div class="admin-stat__hint">With Check-in Status</div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card admin-stat h-100">
                <div class="card-body">
                    <div class="admin-stat__label">Rooms Occupied</div>
                    <div class="admin-stat__value">{{ $totalTerisi }} <small>/ {{ $totalKuota }} units</small></div>
                    <div class="admin-stat__hint">From all room types</div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card admin-stat h-100">
                <div class="card-body">
                    <div class="admin-stat__label">Waiting for Confirmation</div>
                    <div class="admin-stat__value">{{ $menungguKonfirmasi }}</div>
                    <div class="admin-stat__hint">Bookings with Status : Waiting</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8 d-flex flex-column gap-3">
            {{-- Check-in hari ini --}}
            <section class="card admin-card" aria-labelledby="judul-checkin">
                <div class="card-header">
                    <h2 class="h5 as-admin-heading mb-0" id="judul-checkin">Today's Check-ins</h2>
                </div>
                @if ($bookingHariIni->isEmpty())
                    <div class="card-body text-body-secondary">No check-in scheduled for today.</div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 as-bookings-table">
                            <thead>
                                <tr>
                                    <th scope="col">Bookings</th>
                                    <th scope="col">Owner</th>
                                    <th scope="col">Pet</th>
                                    <th scope="col">Room</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bookingHariIni as $booking)
                                    <tr>
                                        <td class="fw-bold">
                                            @if ($adaDetail)
                                                <a href="{{ route('admin.bookings.show', $booking) }}">{{ $booking->kode }}</a>
                                            @else
                                                {{ $booking->kode }}
                                            @endif
                                        </td>
                                        <td>{{ $booking->user->name }}</td>
                                        <td>{{ $booking->pet->nama }}</td>
                                        <td>{{ $booking->room->nama }}</td>
                                        <td><span class="badge {{ $booking->status_css }}">{{ $booking->status_label }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            {{-- Sedang menginap --}}
            <section class="card admin-card" aria-labelledby="judul-menginap">
                <div class="card-header">
                    <h2 class="h5 as-admin-heading mb-0" id="judul-menginap">Pets Currently Staying</h2>
                </div>
                @if ($sedangMenginap->isEmpty())
                    <div class="card-body text-body-secondary">No pets currently staying.</div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 as-bookings-table">
                            <thead>
                                <tr>
                                    <th scope="col">Pet</th>
                                    <th scope="col">Owner</th>
                                    <th scope="col">Room</th>
                                    <th scope="col">Check-out</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sedangMenginap as $booking)
                                    <tr>
                                        <td class="fw-bold">{{ $booking->pet->nama }}</td>
                                        <td>{{ $booking->user->name }}</td>
                                        <td>{{ $booking->room->nama }}</td>
                                        <td>{{ $booking->tgl_keluar->translatedFormat('d M Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>

        {{-- Okupansi per tipe kamar --}}
        <div class="col-lg-4">
            <section class="card admin-card h-100" aria-labelledby="judul-okupansi">
                <div class="card-header">
                    <h2 class="h5 as-admin-heading mb-0" id="judul-okupansi">Rooms Occupied</h2>
                </div>
                <div class="card-body">
                    @forelse ($kamar as $k)
                        @php $persen = $k->kuota > 0 ? min(100, round($k->terisi / $k->kuota * 100)) : 0; @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between as-body-sm mb-1">
                                <span class="fw-bold">{{ $k->nama }}</span>
                                <span>{{ $k->terisi }} / {{ $k->kuota }} unit</span>
                            </div>
                            <div class="progress" role="progressbar" aria-label="Kamar {{ $k->nama }} terisi"
                                 aria-valuenow="{{ $persen }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar" style="width: {{ $persen }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-body-secondary mb-0">No room data available.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection