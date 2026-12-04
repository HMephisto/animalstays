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
            'nama.required' => 'Room name is required.',
            'nama.max' => 'Room name may not exceed 100 characters.',
            'slug.required' => 'Slug is required.',
            'slug.max' => 'Slug may not exceed 120 characters.',
            'slug.unique' => 'Slug is already taken.',
            'deskripsi.max' => 'Description may not exceed 2000 characters.',
            'harga_per_hari.required' => 'Price per day is required.',
            'harga_per_hari.integer' => 'Price per day must be a whole number, without dots or commas.',
            'harga_per_hari.min' => 'Price per day must be at least Rp 1.',
            'harga_per_hari.max' => 'Price per day is too high.',
            'kuota.required' => 'Quota is required.',
            'kuota.integer' => 'Quota must be a whole number.',
            'kuota.min' => 'Min quota is 1 unit.',
            'kuota.max' => 'Max quota is 1000 unit.',
            'fasilitas.max' => 'Facilities may not exceed 2000 characters.',
            'foto.image' => 'File must be an image.',
            'foto.mimes' => 'Photo must be in JPG, PNG, or WEBP format.',
            'foto.max' => 'Photo size must not exceed 2 MB.',
            'foto.uploaded' => 'Photo failed to upload. Please ensure its size is not more than 2 MB.',
            'string' => ':attribute is not valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama' => 'Room Name',
            'slug' => 'Slug',
            'deskripsi' => 'Description',
            'harga_per_hari' => 'Price per Day',
            'kuota' => 'Quota',
            'fasilitas' => 'Facilities',
            'foto' => 'Photo',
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