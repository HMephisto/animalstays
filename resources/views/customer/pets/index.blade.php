@extends('layouts.app')

@section('title', 'My pets | AnimalStays')

@section('content')
    <main id="main-content" class="container py-4 py-lg-5 text-break">
        <div class="row">
            <div class="col-12 d-flex flex-column align-items-start gap-3">
                <p class="as-label-sm mb-0">Your little companions</p>

                <h1 class="h1 font-display mb-0">My pets</h1>

                <p class="text-body-secondary mb-0">
                    Keep their profile and care notes up to date before their next stay.
                </p>

                @if(session('status'))
                    <div class="alert alert-success mb-0" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @error('delete')
                    <div class="alert alert-danger mb-0" role="alert">
                        {{ $message }}
                    </div>
                @enderror

                <a href="{{ route('pets.create') }}" class="btn btn-primary">
                    Add a pet
                </a>

                <div class="row g-4 align-self-stretch">
                @forelse($pets as $pet)
                    <div class="col-lg-6">
                    <article
                        class="card h-100 border-0 rounded-4 bg-white p-4 d-flex flex-column gap-3"
                        aria-labelledby="pet-name-{{ $pet->id }}"
                    >
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <span class="as-avatar d-inline-flex align-items-center justify-content-center flex-shrink-0 rounded-circle bg-peach fw-bold fs-5" aria-hidden="true">
                                    {{ \Illuminate\Support\Str::upper(
                                        \Illuminate\Support\Str::substr($pet->nama, 0, 1)
                                    ) }}
                                </span>

                                <div class="text-break">
                                    <h2
                                        id="pet-name-{{ $pet->id }}"
                                        class="h5 mb-1 text-break"
                                    >
                                        {{ $pet->nama }}
                                    </h2>

                                    <p class="as-body-sm text-body-secondary mb-0">
                                        {{ ['kucing' => 'Cat', 'anjing' => 'Dog'][$pet->jenis] ?? $pet->jenis }}
                                        @if($pet->ras)
                                            · {{ $pet->ras }}
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <p class="as-body-sm text-body-secondary mb-0">
                                {{ ['jantan' => 'Male', 'betina' => 'Female'][$pet->jenis_kelamin] ?? 'Sex not specified' }}
                                · {{ $pet->catatan ? 'Care notes added' : 'No care notes yet' }}
                            </p>
                        </div>

                        <dl class="row g-3 mb-0">
                            <div class="col-sm-6">
                                <dt class="as-label-sm">Date of birth</dt>
                                <dd class="mb-0">
                                    {{ $pet->tgl_lahir?->format('d M Y') ?? 'Not provided' }}
                                </dd>
                            </div>

                            <div class="col-sm-6">
                                <dt class="as-label-sm">Weight</dt>
                                <dd class="mb-0">
                                    {{ $pet->berat !== null ? $pet->berat . ' kg' : 'Not provided' }}
                                </dd>
                            </div>
                        </dl>

                        <h3 class="h6 mb-0">Care notes</h3>

                        <p class="as-pre-wrap text-body-secondary mb-0">
                            {{ $pet->catatan ?: 'No care notes added yet.' }}
                        </p>

                        @if($pet->bookings_count > 0)
                            <p class="as-body-sm text-body-secondary mb-0">
                                Linked to booking records. This profile cannot be deleted.
                            </p>
                        @endif

                        <div class="d-flex flex-wrap gap-2 mt-auto">
                            <a href="{{ route('bookings.create', ['pet_id' => $pet->id]) }}"
                               class="btn btn-primary">Plan a stay</a>
                            <a
                                href="{{ route('pets.edit', $pet->id) }}"
                                class="btn btn-secondary"
                            >
                                Edit profile
                            </a>

                            <a
                                href="{{ route('pets.delete', $pet->id) }}"
                                class="btn btn-danger"
                            >
                                Delete pet
                            </a>
                        </div>
                    </article>
                    </div>
                @empty
                    <div class="col-12">
                    <section class="card border-0 rounded-4 bg-white p-4 p-lg-5 d-flex flex-column gap-3">
                        <h2 class="h2 font-display mb-0">No little companions yet.</h2>

                        <p class="text-body-secondary mb-0">
                            Add your first pet to keep their profile and care notes in one place.
                        </p>
                    </section>
                    </div>
                @endforelse
                </div>
            </div>
        </div>
    </main>
@endsection