<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'nama', 'jenis', 'ras',
        'jenis_kelamin', 'tgl_lahir', 'berat', 'catatan',
    ];

    protected $casts = [
        'tgl_lahir' => 'date',
        'berat' => 'decimal:2',
    ];

    // Pet belongsTo User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Dipakai halaman admin: riwayat booking per hewan
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}