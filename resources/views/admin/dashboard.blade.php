@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    @php $adaDetail = Route::has('admin.bookings.show'); @endphp

    <div class="mb-4">
        <h1 class="h3 as-admin-heading mb-1">Dashboard</h1>
        <p class="text-body-secondary mb-0">Ringkasan operasional, {{ now()->translatedFormat('l, d F Y') }}</p>
    </div>

    {{-- Kartu ringkasan --}}
    <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
        <div class="col">
            <div class="card admin-stat h-100">
                <div class="card-body">
                    <div class="admin-stat__label">Booking hari ini</div>
                    <div class="admin-stat__value">{{ $bookingHariIni->count() }}</div>
                    <div class="admin-stat__hint">Jadwal check-in hari ini</div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card admin-stat h-100">
                <div class="card-body">
                    <div class="admin-stat__label">Hewan menginap</div>
                    <div class="admin-stat__value">{{ $sedangMenginap->count() }}</div>
                    <div class="admin-stat__hint">Berstatus Check-in</div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card admin-stat h-100">
                <div class="card-body">
                    <div class="admin-stat__label">Kamar terisi</div>
                    <div class="admin-stat__value">{{ $totalTerisi }} <small>/ {{ $totalKuota }} unit</small></div>
                    <div class="admin-stat__hint">Dari seluruh tipe kamar</div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card admin-stat h-100">
                <div class="card-body">
                    <div class="admin-stat__label">Menunggu konfirmasi</div>
                    <div class="admin-stat__value">{{ $menungguKonfirmasi }}</div>
                    <div class="admin-stat__hint">Booking berstatus Menunggu</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8 d-flex flex-column gap-3">
            {{-- Check-in hari ini --}}
            <section class="card admin-card" aria-labelledby="judul-checkin">
                <div class="card-header">
                    <h2 class="h5 as-admin-heading mb-0" id="judul-checkin">Check-in hari ini</h2>
                </div>
                @if ($bookingHariIni->isEmpty())
                    <div class="card-body text-body-secondary">Tidak ada jadwal check-in hari ini.</div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 as-bookings-table">
                            <thead>
                                <tr>
                                    <th scope="col">Booking</th>
                                    <th scope="col">Pemilik</th>
                                    <th scope="col">Hewan</th>
                                    <th scope="col">Kamar</th>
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
                    <h2 class="h5 as-admin-heading mb-0" id="judul-menginap">Hewan yang sedang menginap</h2>
                </div>
                @if ($sedangMenginap->isEmpty())
                    <div class="card-body text-body-secondary">Belum ada hewan yang sedang menginap.</div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 as-bookings-table">
                            <thead>
                                <tr>
                                    <th scope="col">Hewan</th>
                                    <th scope="col">Pemilik</th>
                                    <th scope="col">Kamar</th>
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
                    <h2 class="h5 as-admin-heading mb-0" id="judul-okupansi">Kamar terisi</h2>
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
                        <p class="text-body-secondary mb-0">Belum ada data kamar.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection