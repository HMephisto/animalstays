@extends('layouts.admin')

@section('title', 'Ubah kamar')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary btn-sm mb-3">&larr; Semua kamar</a>
        <h1 class="h3 as-admin-heading mb-1">Ubah kamar {{ $room->nama }}</h1>
        <p class="text-body-secondary mb-0">Perubahan harga tidak memengaruhi total pada booking yang sudah dibuat.</p>
    </div>

    <form method="POST" action="{{ route('admin.rooms.update', $room) }}" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')
        @include('admin.rooms._form')
    </form>
@endsection