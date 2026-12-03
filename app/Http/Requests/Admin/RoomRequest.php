<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    // Rapikan slug sebelum divalidasi; kosong = dibuat otomatis dari nama kamar
    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => Str::slug((string) ($this->input('slug') ?: $this->input('nama'))),
        ]);
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'slug' => [
                'required', 'string', 'max:120',
                // saat edit, slug milik kamar ini sendiri dikecualikan dari cek unik
                Rule::unique('rooms', 'slug')->ignore($this->route('room')),
            ],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'harga_per_hari' => ['required', 'integer', 'min:1', 'max:100000000'],
            'kuota' => ['required', 'integer', 'min:1', 'max:1000'],
            'fasilitas' => ['nullable', 'string', 'max:2000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama kamar wajib diisi.',
            'nama.max' => 'Nama kamar maksimal 100 karakter.',
            'slug.required' => 'Slug wajib diisi.',
            'slug.max' => 'Slug maksimal 120 karakter.',
            'slug.unique' => 'Slug sudah dipakai kamar lain, gunakan slug yang berbeda.',
            'deskripsi.max' => 'Deskripsi maksimal 2000 karakter.',
            'harga_per_hari.required' => 'Harga per hari wajib diisi.',
            'harga_per_hari.integer' => 'Harga per hari harus berupa angka bulat, tanpa titik atau koma.',
            'harga_per_hari.min' => 'Harga per hari minimal Rp 1.',
            'harga_per_hari.max' => 'Harga per hari terlalu besar.',
            'kuota.required' => 'Kuota wajib diisi.',
            'kuota.integer' => 'Kuota harus berupa angka bulat.',
            'kuota.min' => 'Kuota minimal 1 unit.',
            'kuota.max' => 'Kuota maksimal 1000 unit.',
            'fasilitas.max' => 'Daftar fasilitas terlalu panjang (maksimal 2000 karakter).',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'foto.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya tidak lebih dari 2 MB.',
            'string' => ':attribute tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama' => 'Nama kamar',
            'slug' => 'Slug',
            'deskripsi' => 'Deskripsi',
            'harga_per_hari' => 'Harga per hari',
            'kuota' => 'Kuota',
            'fasilitas' => 'Fasilitas',
            'foto' => 'Foto',
        ];
    }

    /**
     * Data siap simpan (tanpa foto; foto ditangani controller).
     * Fasilitas dari textarea (satu per baris) diubah menjadi array.
     */
    public function dataRoom(): array
    {
        $data = $this->safe()->only(['nama', 'slug', 'deskripsi', 'harga_per_hari', 'kuota']);

        $data['fasilitas'] = collect(preg_split('/\R/', (string) $this->input('fasilitas')))
            ->map(fn ($baris) => trim($baris))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $data['aktif'] = $this->boolean('aktif');

        return $data;
    }
}