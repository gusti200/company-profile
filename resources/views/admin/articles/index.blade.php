@extends('layouts.admin')
@section('title', 'Artikel')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold mb-0">Artikel / Berita</h2>
    <a href="{{ route('admin.articles.create') }}" class="btn btn-warning">+ Tambah Artikel</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Gambar</th><th>Judul</th><th>Status</th><th>Dibuat</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($articles as $a)
                <tr>
                    <td>{{ $articles->firstItem() + $loop->index }}</td>
                    <td>@if ($a->image)<img src="{{ asset($a->image) }}" class="thumb" alt="">@else <span class="text-muted">-</span>@endif</td>
                    <td>{{ $a->title }}</td>
                    <td><span class="badge {{ $a->is_published ? 'bg-success' : 'bg-secondary' }}">{{ $a->is_published ? 'Terbit' : 'Draft' }}</span></td>
                    <td>{{ $a->created_at->format('d M Y') }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.articles.edit', $a) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.articles.destroy', $a) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus artikel ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada artikel.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $articles->links() }}</div>
@endsection
