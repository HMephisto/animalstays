@extends('layouts.app')

@section('title', 'Delete pet | AnimalStays')

@section('content')
    <main id="main-content" class="container py-4 py-lg-5 text-break">
        <div class="row">
            <div class="col-md-8 col-lg-6">
            <section
                class="card border-0 rounded-4 bg-antique p-4 p-lg-5 d-flex flex-column gap-3"
                aria-labelledby="delete-title"
            >
                <h1 id="delete-title" class="h2 font-display mb-0">
                    Delete {{ $pet->nama }}’s profile?
                </h1>

                @if($hasBookings)
                    <p class="mb-0">
                        This profile is linked to booking records and cannot be deleted.
                        You can still update its profile and care notes.
                    </p>
                @else
                    <p class="mb-0">
                        This permanently removes the pet profile.
                        You cannot undo this action.
                    </p>

                    <p class="mb-0">
                        Profiles linked to booking records cannot be deleted.
                    </p>
                @endif

                <a href="{{ route('pets.index') }}" class="btn btn-primary w-100">
                    Keep pet
                </a>

                @unless($hasBookings)
                    <form
                        method="POST"
                        action="{{ route('pets.destroy', $pet->id) }}"
                        class="m-0"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger w-100">
                            Yes, delete pet
                        </button>
                    </form>
                @endunless
            </section>
            </div>
        </div>
    </main>
@endsection