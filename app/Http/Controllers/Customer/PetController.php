<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\PetRequest;
use App\Models\Pet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class PetController extends Controller
{
    public function index(Request $request): View
    {
        $pets = $request->user()
            ->pets()
            ->withCount('bookings')
            ->latest()
            ->get();
        return view('customer.pets.index', compact('pets'));
    }
    public function create(): View
    {
        return view('customer.pets.form', [
            'pet' => new Pet(),
            'editing' => false,
        ]);
    }
    public function store(PetRequest $request): RedirectResponse
    {
        $data = $request->safe()->only([
            'nama',
            'jenis',
            'ras',
            'jenis_kelamin',
            'tgl_lahir',
            'berat',
            'catatan',
        ]);
        $pet = $request->user()->pets()->create($data);

        $draft = $request->session()->get('customer.booking_draft');

        if (is_array($draft)) {
            $parameters = array_intersect_key($draft, array_flip([
                'room_id', 'tgl_masuk', 'tgl_keluar',
            ]));
            $parameters['pet_id'] = $pet->id;

            return redirect()->route('bookings.create', $parameters)
                ->with('status', 'Your pet profile has been added. Continue planning their stay.');
        }

        return Redirect()
            ->route('pets.index')
            ->with('status', 'Your pet profile has been added.');
    }
    public function edit(Request $request, string $pet): View
    {
        $profile = $request->user()->pets()->findOrFail($pet);
        return view('customer.pets.form', [
            'pet' => $profile,
            'editing' => true,
        ]);
    }
    public function update(
        PetRequest $request,
        string $pet
    ): RedirectResponse {
        $profile = $request->user()->pets()->findOrFail($pet);
        $data = $request->safe()->only([
            'nama',
            'jenis',
            'ras',
            'jenis_kelamin',
            'tgl_lahir',
            'berat',
            'catatan',
        ]);
        $profile->update($data);
        return redirect()
            ->route('pets.index')
            ->with('status', 'Your pet profile has been updated.');
    }
    public function confirmDelete(Request $request, string $pet): View
    {
        $profile = $request->user()->pets()->findOrFail($pet);
        return view('customer.pets.delete', [
            'pet' => $profile,
            'hasBookings' => $profile->bookings()->exists(),
        ]);
    }
    public function destroy(
        Request $request,
        string $pet
    ): RedirectResponse {
        return DB::transaction(function () use ($request, $pet) {
            $profile = $request->user()
                ->pets()
                ->lockForUpdate()
                ->findOrFail($pet);
            if ($profile->bookings()->exists()) {
                return redirect()
                    ->route('pets.index')
                    ->withErrors([
                        'delete' => 'This pet cannot be deleted because it is linked to booking records.',
                    ]);
            }
            $profile->delete();
            return redirect()
                ->route('pets.index')
                ->with('status', 'Your pet profile has been deleted.');
        });
    }
}
