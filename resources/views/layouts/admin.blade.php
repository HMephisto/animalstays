<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dashboard') | AnimalStays Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Gloock&family=Nunito+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet"
    >

    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body>
@php
    // Menu sidebar. Item tanpa route (belum dibuat) tampil nonaktif, jadi tidak error.
    $menu = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard',       'active' => 'admin.dashboard'],
        ['label' => 'Rooms',     'route' => 'admin.rooms.index',     'active' => 'admin.rooms.*'],
        ['label' => 'Bookings',   'route' => 'admin.bookings.index',  'active' => 'admin.bookings.*'],
        ['label' => 'Customers', 'route' => 'admin.customers.index', 'active' => 'admin.customers.*'],
    ];
@endphp

<div class="admin-shell">
    {{-- Sidebar --}}
    <aside class="offcanvas-lg offcanvas-start admin-sidebar" tabindex="-1" id="adminSidebar"
           aria-labelledby="adminSidebarLabel">
        <div class="offcanvas-header d-lg-none">
            <span class="font-display fs-4" id="adminSidebarLabel">AnimalStays</span>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                    data-bs-target="#adminSidebar" aria-label="Tutup menu"></button>
        </div>

        <div class="offcanvas-body flex-column">
            <a href="{{ route('admin.dashboard') }}" class="admin-brand d-none d-lg-block">AnimalStays</a>
            <span class="as-caption text-body-secondary d-none d-lg-block mb-3">ADMIN PANEL</span>

            <nav aria-label="Menu admin">
                <ul class="nav as-nav flex-column gap-1">
                    @foreach ($menu as $item)
                        @php
                            $ada = Route::has($item['route']);
                            $aktif = request()->routeIs($item['active']);
                        @endphp
                        <li class="nav-item">
                            <a class="nav-link {{ $aktif ? 'active' : '' }}"
                               href="{{ $ada ? route($item['route']) : '#' }}"
                               @if ($aktif) aria-current="page" @endif
                               @unless ($ada) aria-disabled="true" tabindex="-1" @endunless>
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </aside>

    <div class="admin-main">
        {{-- Header --}}
        <header class="admin-header">
            <button type="button" class="btn btn-secondary btn-sm d-lg-none" data-bs-toggle="offcanvas"
                    data-bs-target="#adminSidebar" aria-controls="adminSidebar">Menu</button>

            <div class="ms-auto d-flex align-items-center gap-3">
                <div class="text-end d-none d-sm-block">
                    <div class="as-label-sm">{{ auth()->user()->name }}</div>
                    <div class="as-caption text-body-secondary">Administrator</div>
                </div>
                <span class="as-avatar d-inline-flex align-items-center justify-content-center flex-shrink-0 rounded-circle bg-peach text-body-emphasis fw-bold fs-5 overflow-hidden" aria-hidden="true">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm">Logout</button>
                </form>
            </div>
        </header>

        {{-- Konten halaman --}}
        <main class="admin-content">
            @if (session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>