@extends('layouts.admin')

@section('title', 'Tambah kamar')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary btn-sm mb-3">&larr; Semua kamar</a>
        <h1 class="h3 as-admin-heading mb-1">Tambah kamar</h1>
        <p class="text-body-secondary mb-0">Isi data tipe kamar baru. Semua data dapat diubah kembali nanti.</p>
    </div>

    <form method="POST" action="{{ route('admin.rooms.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @include('admin.rooms._form')
    </form>
@endsection