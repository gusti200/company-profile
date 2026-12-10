@extends('layouts.admin')
@section('title', 'Produk / Layanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold mb-0">Produk / Layanan</h2>
    <a href="{{ route('admin.services.create') }}" class="btn btn-warning">+ Tambah Layanan</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Unggulan</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($services as $s)
                <tr>
                    <td>{{ $services->firstItem() + $loop->index }}</td>
                    <td><img src="{{ asset($s->image) }}" class="thumb" alt=""></td>
                    <td>{{ $s->name }}</td>
                    <td><span class="badge bg-dark">{{ $s->category }}</span></td>
                    <td>{{ $s->is_featured ? 'Ya' : '-' }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.services.edit', $s) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.services.destroy', $s) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus layanan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada layanan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $services->links() }}</div>
@endsection
