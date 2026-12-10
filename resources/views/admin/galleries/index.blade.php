@extends('layouts.admin')
@section('title', 'Galeri')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold mb-0">Galeri</h2>
    <a href="{{ route('admin.galleries.create') }}" class="btn btn-warning">+ Tambah Foto</a>
</div>

<div class="row g-3">
    @forelse ($galleries as $g)
        <div class="col-sm-6 col-lg-4 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <img src="{{ asset($g->image) }}" class="card-img-top" style="height:180px;object-fit:cover" alt="{{ $g->title }}">
                <div class="card-body">
                    <h6 class="fw-bold mb-1">{{ $g->title }}</h6>
                    <p class="small text-muted mb-0">{{ $g->caption }}</p>
                </div>
                <div class="card-footer bg-white border-0 d-flex gap-2">
                    <a href="{{ route('admin.galleries.edit', $g) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                    <form action="{{ route('admin.galleries.destroy', $g) }}" method="POST"
                          onsubmit="return confirm('Hapus foto ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-light border">Belum ada foto galeri.</div></div>
    @endforelse
</div>
<div class="mt-3">{{ $galleries->links() }}</div>
@endsection
