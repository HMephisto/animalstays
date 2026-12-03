@extends('layouts.admin')

@section('title', 'Kelola booking ' . $booking->kode)

@section('content')
    @php
        $tujuan = $booking->statusTujuan();
        $terkunci = empty($tujuan);
    @endphp

    <div class="mb-4">
        <nav aria-label="Navigasi halaman" class="d-flex align-items-center gap-2 mb-3">
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary btn-sm">&larr; Semua booking</a>
            <span class="as-body-sm text-body-secondary">/ {{ $booking->kode }}</span>
        </nav>

        <div class="d-flex flex-wrap align-items-start justify-content-between gap-3">
            <div>
                <h1 class="h3 as-admin-heading mb-1">Kelola booking</h1>
                <p class="text-body-secondary mb-0">
                    {{ $booking->kode }} · Menginap {{ $booking->pet->nama }} · {{ $booking->rentang_tanggal }}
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
                        <h2 class="h5 as-admin-heading mb-0">Detail booking</h2>
                    </div>
                    <div class="card-body p-4">
                        <p class="as-body-sm text-body-secondary">Detail ini hanya dapat dilihat. Status diubah di panel sebelah kanan.</p>

                        <dl class="row g-3 mb-0">
                            <div class="col-sm-6">
                                <dt class="as-label-sm mb-1">Pemilik</dt>
                                <dd class="mb-0">
                                    {{ $booking->user->name }}
                                    <span class="d-block as-body-sm text-body-secondary">{{ $booking->user->no_hp ?: 'No. HP belum diisi' }}</span>
                                </dd>
                            </div>
                            <div class="col-sm-6">
                                <dt class="as-label-sm mb-1">Hewan</dt>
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
                                <dt class="as-label-sm mb-1">Kamar</dt>
                                <dd class="mb-0">{{ $booking->room->nama }}</dd>
                            </div>
                            <div class="col-sm-6">
                                <dt class="as-label-sm mb-1">Lama menginap</dt>
                                <dd class="mb-0">{{ $booking->jumlah_hari }} malam</dd>
                            </div>
                            <div class="col-12">
                                <dt class="as-label-sm mb-1">Catatan</dt>
                                <dd class="mb-0">{{ $booking->catatan ?: '-' }}</dd>
                            </div>
                        </dl>

                        <div class="admin-total mt-4">
                            <div class="as-caption">Total booking</div>
                            <div class="admin-total__nilai">{{ $booking->total_format }}</div>
                            <div class="as-caption">Total tercatat untuk {{ $booking->jumlah_hari }} malam</div>
                        </div>

                        @if ($booking->status === 'cancelled' && $booking->dibatalkan_pada)
                            <div class="alert alert-danger mt-3 mb-0" role="status">
                                <div class="alert-heading">Booking dibatalkan</div>
                                Dibatalkan {{ $booking->dibatalkan_pada->translatedFormat('d M Y, H:i') }} ·
                                Refund {{ $booking->refund_persen }}% (Rp {{ number_format($booking->jumlah_refund, 0, ',', '.') }})
                            </div>
                        @endif
                    </div>
                </section>
            </div>

            {{-- Status booking --}}
            <div class="col-lg-5">
                <section class="card admin-card h-100">
                    <div class="card-header">
                        <h2 class="h5 as-admin-heading mb-0">Status booking</h2>
                    </div>
                    <div class="card-body p-4">
                        <p class="as-body-sm text-body-secondary">Pilih status, lalu simpan perubahan.</p>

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
                                            <span class="d-block as-body-sm text-body-secondary">Status saat ini</span>
                                        @elseif ($nilai === 'cancelled' && $boleh)
                                            <span class="d-block as-body-sm text-body-secondary">
                                                Jika dibatalkan hari ini: refund {{ $booking->persenRefund() }}%
                                                (Rp {{ number_format($booking->jumlahRefund(), 0, ',', '.') }})
                                            </span>
                                        @endif
                                    </span>
                                </label>
                            @endforeach
                        </div>

                        @if ($terkunci)
                            <p class="as-body-sm text-body-secondary mt-3 mb-0">
                                Booking berstatus {{ $booking->status_label }} sudah final, jadi statusnya tidak dapat diubah lagi.
                            </p>
                        @endif
                    </div>
                </section>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <p class="as-body-sm text-body-secondary mb-0">Simpan untuk menerapkan perubahan status.</p>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary" @disabled($terkunci)>Simpan perubahan</button>
            </div>
        </div>
    </form>

    {{-- Hapus booking (form terpisah, tidak boleh di dalam form status) --}}
    <section class="card admin-card" aria-labelledby="judul-hapus">
        <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h2 class="h6 as-admin-heading text-danger mb-1" id="judul-hapus">Hapus booking</h2>
                <p class="as-body-sm text-body-secondary mb-0">
                    Menghapus booking ini secara permanen. Ini berbeda dengan mengubah statusnya menjadi Dibatalkan.
                    @if ($booking->status === 'checked_in')
                        Booking berstatus Check-in tidak dapat dihapus.
                    @endif
                </p>
            </div>
            <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}"
                  onsubmit="return confirm('Hapus booking ini secara permanen? Tindakan ini tidak dapat dibatalkan.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" @disabled($booking->status === 'checked_in')>Hapus booking</button>
            </form>
        </div>
    </section>
@endsection