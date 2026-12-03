@extends('layouts.admin')

@section('title', 'Booking')

@section('content')
    <div class="mb-4">
        <h1 class="h3 as-admin-heading mb-1">Booking</h1>
        <p class="text-body-secondary mb-0">Pantau semua booking dan kelola statusnya.</p>
    </div>

    <section class="card admin-card" aria-label="Daftar booking">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
            <span class="as-body-sm text-body-secondary">
                {{ $bookings->total() }} booking · {{ $status ? $daftarStatus[$status] : 'Semua status' }}
            </span>

            <form method="GET" action="{{ route('admin.bookings.index') }}" class="admin-filter">
                <label for="status" class="visually-hidden">Filter status</label>
                <select id="status" name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua status</option>
                    @foreach ($daftarStatus as $nilai => $label)
                        <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $label }}</option>
                    @endforeach
                </select>
                <noscript><button type="submit" class="btn btn-secondary btn-sm mt-2">Terapkan</button></noscript>
            </form>
        </div>

        @if ($bookings->isEmpty())
            <div class="card-body">
                <div class="as-empty-state">
                    <h2 class="h5 as-admin-heading">Tidak ada booking</h2>
                    <p class="text-body-secondary">
                        {{ $status ? 'Belum ada booking dengan status ini.' : 'Booking dari pelanggan akan muncul di sini.' }}
                    </p>
                    @if ($status)
                        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">Tampilkan semua</a>
                    @endif
                </div>
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0 as-bookings-table">
                    <thead>
                        <tr>
                            <th scope="col">Booking</th>
                            <th scope="col">Pemilik</th>
                            <th scope="col">Hewan</th>
                            <th scope="col">Kamar</th>
                            <th scope="col">Tanggal menginap</th>
                            <th scope="col">Total</th>
                            <th scope="col">Status</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            <tr>
                                <td class="fw-bold">
                                    <a href="{{ route('admin.bookings.show', $booking) }}">{{ $booking->kode }}</a>
                                </td>
                                <td>{{ $booking->user->name }}</td>
                                <td>{{ $booking->pet->nama }}</td>
                                <td>{{ $booking->room->nama }}</td>
                                <td>{{ $booking->rentang_tanggal }}</td>
                                <td class="fw-bold">{{ $booking->total_format }}</td>
                                <td><span class="badge {{ $booking->status_css }}">{{ $booking->status_label }}</span></td>
                                <td>
                                    <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-secondary btn-sm">Kelola</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($bookings->hasPages())
                <div class="card-footer bg-transparent">{{ $bookings->links() }}</div>
            @endif
        @endif
    </section>
@endsection