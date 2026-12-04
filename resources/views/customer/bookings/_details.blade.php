<span class="badge {{ $booking->status_css }} mb-3">{{ $statuses[$booking->status] ?? $booking->status }}</span>
<h2 class="as-h3 mb-4">{{ $booking->kode }} · {{ $booking->pet?->nama ?? 'Pet profile unavailable' }}</h2>
@if($booking->room?->foto_url)
    <div class="ratio ratio-16x9 mb-4">
        <img src="{{ $booking->room->foto_url }}" alt="{{ $booking->room->nama }}" class="w-100 h-100 object-fit-cover rounded-3">
    </div>
@endif
<dl class="row gy-2 mb-4">
    <dt class="col-5">Room</dt><dd class="col-7">{{ $booking->room?->nama ?? 'Room unavailable' }}</dd>
    <dt class="col-5">Pet</dt><dd class="col-7">{{ $booking->pet?->nama ?? 'Profile unavailable' }}@if($booking->pet) · {{ ['kucing' => 'Cat', 'anjing' => 'Dog'][$booking->pet->jenis] ?? $booking->pet->jenis }}@endif</dd>
    <dt class="col-5">Check-in</dt><dd class="col-7">{{ $booking->tgl_masuk->format('d M Y') }}</dd>
    <dt class="col-5">Check-out</dt><dd class="col-7">{{ $booking->tgl_keluar->format('d M Y') }}</dd>
    <dt class="col-5">Duration</dt><dd class="col-7">{{ $booking->jumlah_hari }} {{ $booking->jumlah_hari === 1 ? 'night' : 'nights' }}</dd>
    <dt class="col-5">Total</dt><dd class="col-7 fw-bold">{{ $booking->total_format }}</dd>
    <dt class="col-5">Booked by</dt><dd class="col-7">{{ $booking->user?->name ?? 'Customer' }}</dd>
</dl>
<h3 class="as-h6">Care notes for this stay</h3>
<p class="as-pre-wrap mb-0">{{ $booking->catatan ?: 'No additional care notes for this stay.' }}</p>
