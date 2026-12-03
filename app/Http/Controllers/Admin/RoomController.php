<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RoomRequest;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(): View
    {
        $rooms = Room::withCount([
            'bookings as booking_aktif' => fn ($q) => $q->aktif(),
        ])->orderBy('harga_per_hari')->paginate(10);

        return view('admin.rooms.index', compact('rooms'));
    }

    public function create(): View
    {
        return view('admin.rooms.create', ['room' => new Room(['aktif' => true, 'kuota' => 1])]);
    }

    public function store(RoomRequest $request): RedirectResponse
    {
        $data = $request->dataRoom();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('rooms', 'public');
        }

        $room = Room::create($data);

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', "Kamar {$room->nama} berhasil ditambahkan.");
    }

    public function edit(Room $room): View
    {
        return view('admin.rooms.edit', compact('room'));
    }

    public function update(RoomRequest $request, Room $room): RedirectResponse
    {
        $data = $request->dataRoom();

        if ($request->hasFile('foto')) {
            $this->hapusFoto($room);
            $data['foto'] = $request->file('foto')->store('rooms', 'public');
        } elseif ($request->boolean('hapus_foto')) {
            $this->hapusFoto($room);
            $data['foto'] = null;
        }

        $room->update($data);

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', "Kamar {$room->nama} berhasil diperbarui.");
    }

    public function destroy(Room $room): RedirectResponse
    {
        // Kamar yang pernah dipakai booking tidak boleh dihapus (relasi menjaga riwayat)
        if ($room->bookings()->exists()) {
            return redirect()
                ->route('admin.rooms.index')
                ->with('error', "Kamar {$room->nama} tidak dapat dihapus karena sudah memiliki riwayat booking. Nonaktifkan kamar sebagai gantinya.");
        }

        $this->hapusFoto($room);
        $room->delete();

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', "Kamar {$room->nama} berhasil dihapus.");
    }

    private function hapusFoto(Room $room): void
    {
        if ($room->foto) {
            Storage::disk('public')->delete($room->foto);
        }
    }
}