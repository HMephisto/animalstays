@php
    $checkInValue = old('tgl_masuk', $checkIn);
    $checkOutValue = old('tgl_keluar', $checkOut);
    $checkInValue = is_string($checkInValue) ? $checkInValue : '';
    $checkOutValue = is_string($checkOutValue) ? $checkOutValue : '';
@endphp

@if($errors->any())
    <div class="alert alert-danger" role="alert">
        <p class="alert-heading">Please check your dates.</p>
        <ul class="mb-0">
            @foreach($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="{{ ($stacked ?? false) ? 'd-grid gap-3' : 'row g-3 align-items-start' }}">
    <div class="{{ ($stacked ?? false) ? '' : 'col-12 col-md-4' }}">
        <label class="form-label" for="tgl_masuk">Check-in</label>
        <input type="date" class="form-control @error('tgl_masuk') is-invalid @enderror"
               id="tgl_masuk" name="tgl_masuk" value="{{ $checkInValue }}"
               min="{{ today()->toDateString() }}" max="{{ today()->addYear()->toDateString() }}" required
               aria-describedby="check-in-help @error('tgl_masuk') check-in-error @enderror"
               @error('tgl_masuk') aria-invalid="true" @enderror>
        <div id="check-in-help" class="form-text">First night of their stay</div>
        @error('tgl_masuk')<div id="check-in-error" class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="{{ ($stacked ?? false) ? '' : 'col-12 col-md-4' }}">
        <label class="form-label" for="tgl_keluar">Check-out</label>
        <input type="date" class="form-control @error('tgl_keluar') is-invalid @enderror"
               id="tgl_keluar" name="tgl_keluar" value="{{ $checkOutValue }}"
               min="{{ today()->toDateString() }}" max="{{ today()->addYear()->toDateString() }}" required
               aria-describedby="check-out-help @error('tgl_keluar') check-out-error @enderror"
               @error('tgl_keluar') aria-invalid="true" @enderror>
        <div id="check-out-help" class="form-text">Departure day; at least one night after check-in</div>
        @error('tgl_keluar')<div id="check-out-error" class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="{{ ($stacked ?? false) ? 'd-grid' : 'col-12 col-md-4 d-grid pt-md-4' }}">
        <button type="submit" class="btn btn-primary">Check availability</button>
    </div>
</div>
