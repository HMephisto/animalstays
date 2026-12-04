@if($photo)
    <div class="ratio ratio-16x9">
        <img src="{{ $photo }}" alt="{{ $room->nama }} room" class="w-100 h-100 rounded-4 object-fit-cover"
             width="640" height="360" loading="lazy" decoding="async">
    </div>
@else
    <div class="ratio ratio-16x9 bg-selected rounded-4">
        <div class="d-flex flex-column align-items-center justify-content-center p-3 text-center">
            <span class="as-h5 mb-2">{{ $room->nama }}</span>
            <span class="as-body-sm text-body-secondary">Room photo not available yet.</span>
        </div>
    </div>
@endif
