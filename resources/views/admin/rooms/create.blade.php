@extends('layouts.admin')

@section('title', 'Tambah kamar')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary btn-sm mb-3">&larr; All rooms</a>
        <h1 class="h3 as-admin-heading mb-1">Add Room</h1>
        <p class="text-body-secondary mb-0">Fill in the details for the new room type. All data can be changed later.</p>
    </div>

    <form method="POST" action="{{ route('admin.rooms.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @include('admin.rooms._form')
    </form>
@endsection