<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $customers = User::where('role', 'customer')
            ->withCount(['pets', 'bookings'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.customers.index', compact('customers', 'q'));
    }

    public function show(User $customer): View
    {
        // Hanya pelanggan yang ditampilkan; akun admin tidak ikut
        abort_unless($customer->role === 'customer', 404);

        $customer->load([
            'pets' => fn ($q) => $q->withCount('bookings')->orderBy('nama'),
            'bookings' => fn ($q) => $q->with(['pet', 'room'])->latest('tgl_masuk'),
        ]);

        return view('admin.customers.show', compact('customer'));
    }
}