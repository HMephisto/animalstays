@extends('layouts.admin')

@section('title', 'Kamar')

@section('content')
    <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h3 as-admin-heading mb-1">Kamar</h1>
            <p class="text-body-secondary mb-0">{{ $rooms->total() }} tipe kamar</p>
        </div>
        <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">Tambah kamar</a>
    </div>

    @if ($rooms->isEmpty())
        <div class="as-empty-state">
            <h2 class="h5 as-admin-heading">Belum ada kamar</h2>
            <p class="text-body-secondary">Tambahkan tipe kamar pertama agar pelanggan bisa melakukan booking.</p>
            <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">Tambah kamar</a>
        </div>
    @else
        <section class="card admin-card" aria-label="Daftar kamar">
            <div class="table-responsive">
                <table class="table align-middle mb-0 as-bookings-table">
                    <thead>
                        <tr>
                            <th scope="col">Kamar</th>
                            <th scope="col">Harga / hari</th>
                            <th scope="col">Kuota</th>
                            <th scope="col">Booking aktif</th>
                            <th scope="col">Status</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rooms as $room)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($room->foto_url)
                                            <img src="{{ $room->foto_url }}" alt="Foto kamar {{ $room->nama }}" class="admin-thumb">
                                        @else
                                            <span class="admin-thumb admin-thumb--kosong" aria-hidden="true"></span>
                                        @endif
                                        <div>
                                            <div class="fw-bold">{{ $room->nama }}</div>
                                            <div class="as-caption text-body-secondary">{{ $room->slug }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="fw-bold">{{ $room->harga_format }}</td>
                                <td>{{ $room->kuota }} unit</td>
                                <td>{{ $room->booking_aktif }}</td>
                                <td>
                                    <span class="badge {{ $room->aktif ? 'as-status-available' : 'as-status-unavailable' }}">
                                        {{ $room->aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.rooms.edit', $room) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                        <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}"
                                              onsubmit="return confirm('Hapus kamar ini? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($rooms->hasPages())
                <div class="card-footer bg-transparent">{{ $rooms->links() }}</div>
            @endif
        </section>
    @endif
@endsection