@extends('layouts.admin')

@section('title', 'Manage Booking ' . $booking->kode)

@section('content')
    @php
        $tujuan = $booking->statusTujuan();
        $terkunci = empty($tujuan);
    @endphp

    <div class="mb-4">
        <nav aria-label="Navigasi halaman" class="d-flex align-items-center gap-2 mb-3">
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary btn-sm">&larr; All Bookings</a>
            <span class="as-body-sm text-body-secondary">/ {{ $booking->kode }}</span>
        </nav>

        <div class="d-flex flex-wrap align-items-start justify-content-between gap-3">
            <div>
                <h1 class="h3 as-admin-heading mb-1">Manage Booking</h1>
                <p class="text-body-secondary mb-0">
                    {{ $booking->kode }} · {{ $booking->pet->nama }} · {{ $booking->rentang_tanggal }}
                </p>
            </div>
            <span class="badge {{ $booking->status_css }}">{{ $booking->status_label }}</span>
        </div>
    </div>

    <form id="form-status" method="POST" action="{{ route('admin.bookings.updateStatus', $booking) }}">
        @csrf
        @method('PATCH')

        <div class="row g-3 mb-3">
            {{-- Detail booking (hanya baca) --}}
            <div class="col-lg-7">

                <section class="card admin-card h-100">
                    <div class="card-header">
                        <h2 class="h5 as-admin-heading mb-0">Booking Details</h2>
                    </div>
                    <div class="card-body p-4">
                        <p class="as-body-sm text-body-secondary">Detail this can only be viewed. Status is changed in the panel on the right.</p>

                        <dl class="row g-3 mb-0">
                            <div class="col-sm-6">
                                <dt class="as-label-sm mb-1">Owner</dt>
                                <dd class="mb-0">
                                    {{ $booking->user->name }}
                                    <span class="d-block as-body-sm text-body-secondary">{{ $booking->user->no_hp ?: 'Phone number can not be empty' }}</span>
                                </dd>
                            </div>
                            <div class="col-sm-6">
                                <dt class="as-label-sm mb-1">Pet</dt>
                                <dd class="mb-0">
                                    {{ $booking->pet->nama }}
                                    <span class="d-block as-body-sm text-body-secondary">
                                        {{ ucfirst($booking->pet->jenis) }}@if ($booking->pet->ras) · {{ $booking->pet->ras }}@endif
                                    </span>
                                </dd>
                            </div>
                            <div class="col-sm-6">
                                <dt class="as-label-sm mb-1">Check-in</dt>
                                <dd class="mb-0">{{ $booking->tgl_masuk->translatedFormat('d F Y') }}</dd>
                            </div>
                            <div class="col-sm-6">
                                <dt class="as-label-sm mb-1">Check-out</dt>
                                <dd class="mb-0">{{ $booking->tgl_keluar->translatedFormat('d F Y') }}</dd>
                            </div>
                            <div class="col-sm-6">
                                <dt class="as-label-sm mb-1">Room</dt>
                                <dd class="mb-0">{{ $booking->room->nama }}</dd>
                            </div>
                            <div class="col-sm-6">
                                <dt class="as-label-sm mb-1">Nights</dt>
                                <dd class="mb-0">{{ $booking->jumlah_hari }} night(s)</dd>
                            </div>
                            <div class="col-12">
                                <dt class="as-label-sm mb-1">List</dt>
                                <dd class="mb-0">{{ $booking->catatan ?: '-' }}</dd>
                            </div>
                        </dl>

                        <div class="admin-total mt-4">
                            <div class="as-caption">Booking Total</div>
                            <div class="admin-total__nilai">{{ $booking->total_format }}</div>
                            <div class="as-caption">Total recorded for {{ $booking->jumlah_hari }} night(s)</div>
                        </div>

                        @if ($booking->status === 'cancelled' && $booking->dibatalkan_pada)
                            <div class="alert alert-danger mt-3 mb-0" role="status">
                                <div class="alert-heading">Booking cancelled</div>
                                Cancelled on {{ $booking->dibatalkan_pada->translatedFormat('d M Y, H:i') }} ·
                                {{ $booking->refund_persen }}% Refund (Rp {{ number_format($booking->jumlah_refund, 0, ',', '.') }})
                            </div>
                        @endif
                    </div>
                </section>
            </div>

            {{-- Status booking --}}
            <div class="col-lg-5">
                <section class="card admin-card h-100">
                    <div class="card-header">
                        <h2 class="h5 as-admin-heading mb-0">Booking Status</h2>
                    </div>
                    <div class="card-body p-4">
                        <p class="as-body-sm text-body-secondary">Choose a status and save the changes.</p>

                        @error('status')
                            <div class="alert alert-danger" role="alert">{{ $message }}</div>
                        @enderror

                        <div class="d-grid gap-2" role="radiogroup" aria-label="Status booking">
                            @foreach ($daftarStatus as $nilai => $label)
                                @php
                                    $sekarang = $booking->status === $nilai;
                                    $boleh = $sekarang || in_array($nilai, $tujuan, true);
                                @endphp
                                <label class="admin-status-option {{ $boleh ? '' : 'is-disabled' }}">
                                    <input type="radio" name="status" value="{{ $nilai }}" class="form-check-input"
                                           @checked(old('status', $booking->status) === $nilai) @disabled(! $boleh)>
                                    <span class="flex-grow-1">
                                        <span class="d-block fw-bold">{{ $label }}</span>
                                        @if ($sekarang)
                                            <span class="d-block as-body-sm text-body-secondary">Current Status</span>
                                        @elseif ($nilai === 'cancelled' && $boleh)
                                            <span class="d-block as-body-sm text-body-secondary">
                                                If booking is cancelled: refund {{ $booking->persenRefund() }}%
                                                (Rp {{ number_format($booking->jumlahRefund(), 0, ',', '.') }})
                                            </span>
                                        @endif
                                    </span>
                                </label>
                            @endforeach
                        </div>

                        @if ($terkunci)
                            <p class="as-body-sm text-body-secondary mt-3 mb-0">
                                Booking state {{ $booking->status_label }} has been finalized, the status cannot be changed.
                            </p>
                        @endif
                    </div>
                </section>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <p class="as-body-sm text-body-secondary mb-0">Save changes.</p>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">Back</a>
                <button type="submit" class="btn btn-primary" @disabled($terkunci)>Save Changes</button>
            </div>
        </div>
    </form>

        <section class="card admin-card" aria-labelledby="judul-hapus">
        <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h2 class="h6 as-admin-heading text-danger mb-1" id="judul-hapus">Delete Booking</h2>
                <p class="as-body-sm text-body-secondary mb-0">
                    Deletes the booking permanently from the system. This action cannot be undone. Proceed with caution.
                    @if ($booking->status === 'checked_in')
                        Bookings with the status "checked_in" cannot be deleted. Please change the status before attempting to delete.
                    @endif
                </p>
            </div>
            <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                    data-bs-target="#modalHapusBooking" @disabled($booking->status === 'checked_in')>
                Delete Booking
            </button>
        </div>
    </section>

    {{-- Modal konfirmasi hapus --}}
    <div class="modal fade" id="modalHapusBooking" tabindex="-1"
         aria-labelledby="judulModalHapus" aria-describedby="isiModalHapus" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title" id="judulModalHapus">Delete Booking {{ $booking->kode }}?</h2>
                </div>
                <div class="modal-body" id="isiModalHapus">
                    This action will permanently delete the booking for {{ $booking->pet->nama }}
                    by {{ $booking->user->name }} ({{ $booking->rentang_tanggal }}) from the booking list.
                    This action cannot be undone. Are you sure you want to proceed?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel Booking</button>
                    <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}"
                          onsubmit="this.querySelector('button[type=submit]').disabled = true">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete Booking</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection