@csrf
<div class="mb-3">
    <label class="form-label" for="title">Judul</label>
    <input type="text" id="title" name="title" value="{{ old('title', $gallery->title ?? '') }}"
           class="form-control @error('title') is-invalid @enderror">
    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label" for="caption">Keterangan</label>
    <input type="text" id="caption" name="caption" value="{{ old('caption', $gallery->caption ?? '') }}"
           class="form-control @error('caption') is-invalid @enderror">
    @error('caption') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-4">
    <label class="form-label" for="image">Foto (JPG/PNG/WEBP, maks 2 MB)</label>
    @if (!empty($gallery->image))
        <div class="mb-2"><img src="{{ asset($gallery->image) }}" height="90" class="rounded" alt=""></div>
    @endif
    <input type="file" id="image" name="image" accept="image/*"
           class="form-control @error('image') is-invalid @enderror">
    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<button class="btn btn-warning">Simpan</button>
<a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary">Batal</a>
