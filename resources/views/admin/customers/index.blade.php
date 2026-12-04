@extends('layouts.admin')

@section('title', 'Customers')

@section('content')
    <div class="mb-4">
        <h1 class="h3 as-admin-heading mb-1">Customers</h1>
        <p class="text-body-secondary mb-0">View customers and the pets registered under them.</p>
    </div>

    <section class="card admin-card" aria-label="Customer list">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
            <span class="as-body-sm text-body-secondary">
                {{ $customers->total() }} {{ \Illuminate\Support\Str::plural('customer', $customers->total()) }}@if ($q !== '') matching "{{ $q }}"@endif
            </span>

            <form method="GET" action="{{ route('admin.customers.index') }}" class="d-flex gap-2">
                <label for="q" class="visually-hidden">Search customers</label>
                <input type="search" id="q" name="q" value="{{ $q }}" class="form-control"
                       placeholder="Search name or email">
                <button type="submit" class="btn btn-primary">Search</button>
                @if ($q !== '')
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">Clear</a>
                @endif
            </form>
        </div>

        @if ($customers->isEmpty())
            <div class="card-body">
                <div class="as-empty-state">
                    <h2 class="h5 as-admin-heading">No customers found</h2>
                    <p class="text-body-secondary">
                        {{ $q !== '' ? 'No customer matches your search.' : 'Customers will appear here after they register.' }}
                    </p>
                </div>
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0 as-bookings-table">
                    <thead>
                        <tr>
                            <th scope="col">Customer</th>
                            <th scope="col">Email</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Pets</th>
                            <th scope="col">Bookings</th>
                            <th scope="col">Joined</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customers as $customer)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="as-avatar" aria-hidden="true">{{ strtoupper(mb_substr($customer->name, 0, 1)) }}</span>
                                        <a href="{{ route('admin.customers.show', $customer) }}" class="fw-bold">{{ $customer->name }}</a>
                                    </div>
                                </td>
                                <td>{{ $customer->email }}</td>
                                <td>{{ $customer->no_hp ?: '-' }}</td>
                                <td>{{ $customer->pets_count }}</td>
                                <td>{{ $customer->bookings_count }}</td>
                                <td>{{ $customer->created_at->translatedFormat('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-secondary btn-sm">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($customers->hasPages())
                <div class="card-footer bg-transparent">{{ $customers->links() }}</div>
            @endif
        @endif
    </section>
@endsection