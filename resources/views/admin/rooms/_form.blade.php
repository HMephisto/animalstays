@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <div class="alert-heading">Data belum bisa disimpan</div>
        Periksa kolom yang ditandai di bawah.
    </div>
@endif

<div class="row g-3 mb-3">
    {{-- Data kamar --}}
    <div class="col-lg-8">
        <section class="card admin-card h-100">
            <div class="card-header">
                <h2 class="h5 as-admin-heading mb-0">Data kamar</h2>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nama" class="form-label">Nama kamar</label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama', $room->nama) }}"
                               class="form-control @error('nama') is-invalid @enderror" maxlength="100" required>
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="slug" class="form-label">Slug</label>
                        <input type="text" id="slug" name="slug" value="{{ old('slug', $room->slug) }}"
                               class="form-control @error('slug') is-invalid @enderror" maxlength="120"
                               placeholder="otomatis dari nama" aria-describedby="slug-bantuan">
                        @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div id="slug-bantuan" class="form-text">Dipakai di alamat halaman publik, misalnya deluxe. Kosongkan untuk dibuat otomatis.</div>
                    </div>

                    <div class="col-md-6">
                        <label for="harga_per_hari" class="form-label">Harga per hari</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text">Rp</span>
                            <input type="number" id="harga_per_hari" name="harga_per_hari"
                                   value="{{ old('harga_per_hari', $room->harga_per_hari) }}"
                                   class="form-control @error('harga_per_hari') is-invalid @enderror"
                                   min="1" step="1" inputmode="numeric" required>
                            @error('harga_per_hari') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="kuota" class="form-label">Kuota (jumlah unit kamar)</label>
                        <input type="number" id="kuota" name="kuota" value="{{ old('kuota', $room->kuota) }}"
                               class="form-control @error('kuota') is-invalid @enderror"
                               min="1" step="1" inputmode="numeric" required>
                        @error('kuota') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="3"
                                  class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $room->deskripsi) }}</textarea>
                        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label for="fasilitas" class="form-label">Fasilitas</label>
                        <textarea id="fasilitas" name="fasilitas" rows="7"
                                  class="form-control @error('fasilitas') is-invalid @enderror"
                                  aria-describedby="fasilitas-bantuan">{{ old('fasilitas', implode("\n", $room->fasilitas ?? [])) }}</textarea>
                        @error('fasilitas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div id="fasilitas-bantuan" class="form-text">Tulis satu fasilitas per baris, misalnya AC atau Personal CCTV.</div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- Foto dan status --}}
    <div class="col-lg-4 d-flex flex-column gap-3">
        <section class="card admin-card">
            <div class="card-header">
                <h2 class="h5 as-admin-heading mb-0">Foto kamar</h2>
            </div>
            <div class="card-body p-4">
                @if ($room->foto_url)
                    <img src="{{ $room->foto_url }}" alt="Foto kamar {{ $room->nama }} saat ini"
                         class="admin-photo-preview mb-3">
                @endif

                <label for="foto" class="form-label">{{ $room->foto ? 'Ganti foto' : 'Unggah foto' }}</label>
                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp"
                       class="form-control @error('foto') is-invalid @enderror" aria-describedby="foto-bantuan">
                @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div id="foto-bantuan" class="form-text">JPG, PNG, atau WEBP, maksimal 2 MB.</div>

                @if ($room->foto)
                    <div class="form-check mt-3">
                        <input type="checkbox" id="hapus_foto" name="hapus_foto" value="1"
                               class="form-check-input" @checked(old('hapus_foto'))>
                        <label for="hapus_foto" class="form-check-label">Hapus foto saat ini</label>
                    </div>
                @endif
            </div>
        </section>

        <section class="card admin-card">
            <div class="card-header">
                <h2 class="h5 as-admin-heading mb-0">Status</h2>
            </div>
            <div class="card-body p-4">
                {{-- hidden 0: kalau sakelar mati, nilai 0 tetap terkirim --}}
                <input type="hidden" name="aktif" value="0">
                <div class="form-check form-switch">
                    <input type="checkbox" id="aktif" name="aktif" value="1" role="switch"
                           class="form-check-input" @checked(old('aktif', $room->aktif))>
                    <label for="aktif" class="form-check-label">Kamar aktif</label>
                </div>
                <div class="form-text">Kamar nonaktif tidak bisa dipilih pada form booking.</div>
            </div>
        </section>
    </div>
</div>

<div class="d-flex justify-content-end gap-2">
    <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan</button>
</div>