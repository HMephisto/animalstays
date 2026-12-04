@extends('layouts.app')

@section('title', ($editing ? 'Edit pet' : 'Add a pet') . ' | AnimalStays')

@section('content')
    @php
        $fields = [
            'nama' => [
                'label' => 'Pet name',
                'type' => 'text',
                'required' => true,
                'helper' => 'Required',
                'placeholder' => 'Enter your pet’s name',
                'maxlength' => 255,
            ],
            'jenis' => [
                'label' => 'Animal type',
                'type' => 'select',
                'required' => true,
                'helper' => 'Choose Cat or Dog.',
                'options' => ['kucing' => 'Cat', 'anjing' => 'Dog'],
            ],
            'ras' => [
                'label' => 'Breed',
                'type' => 'text',
                'helper' => 'Optional',
                'placeholder' => 'Enter breed',
                'maxlength' => 255,
            ],
            'jenis_kelamin' => [
                'label' => 'Sex',
                'type' => 'select',
                'helper' => 'Optional',
                'options' => [
                    '' => 'Not specified',
                    'jantan' => 'Male',
                    'betina' => 'Female',
                ],
            ],
            'tgl_lahir' => [
                'label' => 'Date of birth',
                'type' => 'date',
                'helper' => 'Optional',
            ],
            'berat' => [
                'label' => 'Weight (kg)',
                'type' => 'number',
                'helper' => 'Optional',
                'placeholder' => 'Enter weight',
            ],
            'catatan' => [
                'label' => 'Care notes',
                'type' => 'textarea',
                'helper' => 'Optional — share what the team should know.',
                'placeholder' => 'Feeding routine, health needs or temperament',
                'maxlength' => 5000,
            ],
        ];
    @endphp

    <main id="main-content" class="container py-4 py-lg-5 text-break">
        <div class="row">
            <div class="col-lg-8">
                <a href="{{ route('pets.index') }}" class="btn btn-secondary mb-4">
                    Back to my pets
                </a>

                <p class="as-label-sm mb-2">My pets</p>

                <h1 class="h1 font-display mb-3">
                    @if($editing)
                        A little update for {{ $pet->nama }}.
                    @else
                        Tell us about your pet.
                    @endif
                </h1>

                <p class="text-body-secondary mb-4">
                    These details help the team prepare for a comfortable stay.
                </p>

                <form
                    class="card border-0 rounded-4 bg-white p-4 p-lg-5 d-flex flex-column gap-3"
                    data-pet-form
                    method="POST"
                    action="{{ $editing ? route('pets.update', $pet->id) : route('pets.store') }}"
                    novalidate
                >
                    @csrf

                    @if($editing)
                        @method('PUT')
                    @endif

                    @error('user_id')
                        <div class="alert alert-danger mb-0" role="alert">
                            {{ $message }}
                        </div>
                    @enderror

                    @foreach($fields as $name => $field)
                        @php
                            $storedValue = $name === 'tgl_lahir'
                                ? $pet->tgl_lahir?->format('Y-m-d')
                                : $pet->getAttribute($name);

                            $submittedValue = old($name, $storedValue);
                            $value = is_scalar($submittedValue)
                                ? (string) $submittedValue
                                : '';

                            $invalid = $errors->has($name);
                            $describedBy = $name . '-help'
                                . ($invalid ? ' ' . $name . '-error' : '');
                        @endphp

                        <div>
                            <label for="{{ $name }}" class="form-label as-label-sm">
                                {{ $field['label'] }}
                            </label>

                            @if($field['type'] === 'select')
                                <select
                                    id="{{ $name }}"
                                    name="{{ $name }}"
                                    class="form-select {{ $invalid ? 'is-invalid' : '' }}"
                                    aria-describedby="{{ $describedBy }}"
                                    @if($invalid) aria-invalid="true" @endif
                                    @if($field['required'] ?? false) required @endif
                                >
                                    @if($field['required'] ?? false)
                                        <option value="">Select animal type</option>
                                    @endif

                                    @foreach($field['options'] as $optionValue => $label)
                                        <option
                                            value="{{ $optionValue }}"
                                            @selected($value === (string) $optionValue)
                                        >
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            @elseif($field['type'] === 'textarea')
                                <textarea
                                    id="{{ $name }}"
                                    name="{{ $name }}"
                                    class="form-control {{ $invalid ? 'is-invalid' : '' }}"
                                    rows="4"
                                    maxlength="{{ $field['maxlength'] }}"
                                    placeholder="{{ $field['placeholder'] }}"
                                    aria-describedby="{{ $describedBy }}"
                                    @if($invalid) aria-invalid="true" @endif
                                >{{ $value }}</textarea>
                            @else
                                <input
                                    type="{{ $field['type'] }}"
                                    id="{{ $name }}"
                                    name="{{ $name }}"
                                    value="{{ $value }}"
                                    class="form-control {{ $invalid ? 'is-invalid' : '' }}"
                                    aria-describedby="{{ $describedBy }}"
                                    @if(isset($field['placeholder']))
                                        placeholder="{{ $field['placeholder'] }}"
                                    @endif
                                    @if(isset($field['maxlength']))
                                        maxlength="{{ $field['maxlength'] }}"
                                    @endif
                                    @if($field['required'] ?? false) required @endif
                                    @if($invalid) aria-invalid="true" @endif
                                    @if($field['type'] === 'date')
                                        max="{{ now()->format('Y-m-d') }}"
                                    @endif
                                    @if($field['type'] === 'number')
                                        min="0.01"
                                        max="999.99"
                                        step="0.01"
                                        inputmode="decimal"
                                    @endif
                                >
                            @endif

                            <div id="{{ $name }}-help" class="form-text">
                                {{ $field['helper'] }}
                            </div>

                            @error($name)
                                <div
                                    id="{{ $name }}-error"
                                    class="invalid-feedback"
                                    role="alert"
                                >
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    @endforeach

                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary">
                            {{ $editing ? 'Save changes' : 'Save pet' }}
                        </button>

                        <a href="{{ route('pets.index') }}" class="btn btn-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        document.querySelector('[data-pet-form]')?.addEventListener('submit', function () {
            const button = this.querySelector('button[type="submit"]');

            if (button) {
                button.disabled = true;
                button.setAttribute('aria-busy', 'true');
                button.textContent = 'Saving…';
            }
        });
    </script>
@endpush