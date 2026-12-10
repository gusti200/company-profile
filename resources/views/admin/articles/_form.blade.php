@csrf
<div class="mb-3">
    <label class="form-label" for="title">Judul</label>
    <input type="text" id="title" name="title" value="{{ old('title', $article->title ?? '') }}"
           class="form-control @error('title') is-invalid @enderror">
    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label" for="content">Isi Artikel</label>
    <textarea id="content" name="content" rows="8"
              class="form-control @error('content') is-invalid @enderror">{{ old('content', $article->content ?? '') }}</textarea>
    @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label" for="image">Gambar (JPG/PNG/WEBP, maks 2 MB)</label>
    @if (!empty($article->image))
        <div class="mb-2"><img src="{{ asset($article->image) }}" height="90" class="rounded" alt=""></div>
    @endif
    <input type="file" id="image" name="image" accept="image/*"
           class="form-control @error('image') is-invalid @enderror">
    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="form-check mb-4">
    <input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1"
           {{ old('is_published', $article->is_published ?? true) ? 'checked' : '' }}>
    <label class="form-check-label" for="is_published">Terbitkan</label>
</div>
<button class="btn btn-warning">Simpan</button>
<a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">Batal</a>
