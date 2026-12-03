<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama', 'slug', 'deskripsi', 'harga_per_hari',
        'kuota', 'fasilitas', 'foto', 'aktif',
    ];

    protected $casts = [
        'fasilitas' => 'array',
        'aktif' => 'boolean',
        'harga_per_hari' => 'integer',
        'kuota' => 'integer',
    ];

    // Room hasMany Booking
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // URL foto untuk dipakai di Blade: {{ $room->foto_url }}
    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? Storage::disk('public')->url($this->foto) : null;
    }

    /**
     * Sisa unit kamar yang kosong untuk rentang tanggal tertentu.
     * Dihitung per malam, lalu diambil malam yang paling penuh.
     */
    public function sisaKuota($masuk, $keluar): int
    {
        $masuk = Carbon::parse($masuk)->startOfDay();
        $keluar = Carbon::parse($keluar)->startOfDay();

        if ($keluar->lte($masuk)) {
            return 0;
        }

        $bookings = $this->bookings()
            ->aktif()
            ->bertabrakan($masuk, $keluar)
            ->get(['tgl_masuk', 'tgl_keluar']);

        $terisiMax = 0;

        // Malam terakhir = H-1 dari tanggal keluar (hari keluar tidak dihitung menginap)
        foreach (CarbonPeriod::create($masuk, $keluar->copy()->subDay()) as $malam) {
            $terisi = $bookings
                ->filter(fn ($b) => $b->tgl_masuk->lte($malam) && $b->tgl_keluar->gt($malam))
                ->count();

            $terisiMax = max($terisiMax, $terisi);
        }

        return max(0, $this->kuota - $terisiMax);
    }

    // Method yang dipanggil form booking Hakim: $room->tersedia($masuk, $keluar)
    public function tersedia($masuk, $keluar): bool
    {
        return $this->aktif && $this->sisaKuota($masuk, $keluar) > 0;
    }

    // Total biaya = jumlah malam x harga per hari (dipakai form booking Hakim)
    public function hitungTotal($masuk, $keluar): int
    {
        $malam = Carbon::parse($masuk)->startOfDay()
            ->diffInDays(Carbon::parse($keluar)->startOfDay());

        return (int) $malam * $this->harga_per_hari;
    }

    // Harga tampil: "Rp 115.000"
public function getHargaFormatAttribute(): string
{
    return 'Rp ' . number_format($this->harga_per_hari, 0, ',', '.'); //Di Blade cukup tulis {{ $room->harga_format }}
}
}