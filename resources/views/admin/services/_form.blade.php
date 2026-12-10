@csrf
<div class="row">
    <div class="col-md-8 mb-3">
        <label class="form-label" for="name">Nama Layanan</label>
        <input type="text" id="name" name="name" value="{{ old('name', $service->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label" for="category">Kategori</label>
        <input type="text" id="category" name="category" value="{{ old('category', $service->category ?? '') }}"
               class="form-control @error('category') is-invalid @enderror">
        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="mb-3">
    <label class="form-label" for="description">Deskripsi</label>
    <textarea id="description" name="description" rows="4"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $service->description ?? '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label" for="image">Gambar (JPG/PNG/WEBP, maks 2 MB)</label>
    @if (!empty($service->image))
        <div class="mb-2"><img src="{{ asset($service->image) }}" height="90" class="rounded" alt=""></div>
    @endif
    <input type="file" id="image" name="image" accept="image/*"
           class="form-control @error('image') is-invalid @enderror">
    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="form-check mb-4">
    <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1"
           {{ old('is_featured', $service->is_featured ?? false) ? 'checked' : '' }}>
    <label class="form-check-label" for="is_featured">Tampilkan sebagai layanan unggulan di beranda</label>
</div>
<button class="btn btn-warning">Simpan</button>
<a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">Batal</a>
