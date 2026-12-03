<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    public const STATUS_LABEL = [
        'pending'    => 'Menunggu',
        'confirmed'  => 'Dikonfirmasi',
        'checked_in' => 'Check-in',
        'completed'  => 'Selesai',
        'cancelled'  => 'Dibatalkan',
    ];

    // Class CSS dari tema AnimalStays (resources/scss/_components.scss)
    public const STATUS_CSS = [
        'pending'    => 'as-status-pending',
        'confirmed'  => 'as-status-confirmed',
        'checked_in' => 'as-status-in-house',
        'completed'  => 'as-status-completed',
        'cancelled'  => 'as-status-cancelled',
    ];

    // Alur status yang diizinkan: status sekarang => status berikutnya
    public const ALUR = [
        'pending'    => 'confirmed',
        'confirmed'  => 'checked_in',
        'checked_in' => 'completed',
    ];

    protected $fillable = [
        'user_id', 'pet_id', 'room_id',
        'tgl_masuk', 'tgl_keluar', 'total_harga', 'status', 'catatan',
        'refund_persen', 'jumlah_refund', 'dibatalkan_pada',
    ];

    protected $casts = [
        'tgl_masuk' => 'date',
        'tgl_keluar' => 'date',
        'dibatalkan_pada' => 'datetime',
    ];

    // ---- Relasi: Booking belongsTo User, Pet, Room ----
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    // ---- Scope: dipakai cek ketersediaan, dashboard, dan filter ----
    public function scopeAktif(Builder $query): Builder
    {
        return $query->whereIn('status', ['pending', 'confirmed', 'checked_in']);
    }

    // Booking yang rentangnya beririsan dengan [$masuk, $keluar)
    public function scopeBertabrakan(Builder $query, $masuk, $keluar): Builder
    {
        return $query->where('tgl_masuk', '<', $keluar)
                     ->where('tgl_keluar', '>', $masuk);
    }

    // ---- Accessor untuk tampilan ----
    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABEL[$this->status] ?? $this->status;
    }

    // Kode booking untuk tampilan: AS-0012
    public function getKodeAttribute(): string
    {
        return 'AS-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    public function getStatusCssAttribute(): string
    {
        return self::STATUS_CSS[$this->status] ?? 'as-status-pending';
    }

    public function getJumlahHariAttribute(): int
    {
        return (int) $this->tgl_masuk->diffInDays($this->tgl_keluar);
    }

    // ---- Alur status ----
    public function statusBerikutnya(): ?string
    {
        return self::ALUR[$this->status] ?? null;
    }

    // ---- Kebijakan pembatalan / refund (opsional) ----
    public function persenRefund(?Carbon $sekarang = null): int
    {
        $sekarang = ($sekarang ?? now())->copy()->startOfDay();
        $selisih = (int) $sekarang->diffInDays($this->tgl_masuk->copy()->startOfDay(), false);

        return match (true) {
            $selisih > 14  => 100, // asumsi: belum diatur di website referensi
            $selisih >= 7  => 75,  // D-14 s/d D-7
            $selisih >= 3  => 50,  // D-6 s/d D-3
            default        => 0,   // D-2 s/d hari H
        };
    }

    public function jumlahRefund(?Carbon $sekarang = null): int
    {
        return (int) round($this->total_harga * $this->persenRefund($sekarang) / 100);
    }

    // Rentang tanggal untuk tabel: "12–15 Des 2026"
    public function getRentangTanggalAttribute(): string
    {
        $masuk = $this->tgl_masuk;
        $keluar = $this->tgl_keluar;

        if ($masuk->isSameMonth($keluar)) {
            return $masuk->translatedFormat('d') . '–' . $keluar->translatedFormat('d M Y');
        }

        return $masuk->translatedFormat('d M Y') . ' – ' . $keluar->translatedFormat('d M Y');
    }

    // Total tampil: "Rp 345.000"
    public function getTotalFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }

    // Booking hanya boleh dibatalkan selama belum check-in
    public function dapatDibatalkan(): bool
    {
        return in_array($this->status, ['pending', 'confirmed'], true);
    }

    // Status yang boleh dipilih dari status sekarang: satu langkah maju atau batal
    public function statusTujuan(): array
    {
        $tujuan = [];

        if ($berikutnya = $this->statusBerikutnya()) {
            $tujuan[] = $berikutnya;
        }

        if ($this->dapatDibatalkan()) {
            $tujuan[] = 'cancelled';
        }

        return $tujuan;
    }
}