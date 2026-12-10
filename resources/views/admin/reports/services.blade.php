@extends('layouts.admin')
@section('title', 'Laporan Layanan')

@section('content')
<h2 class="fw-bold mb-3">Laporan Produk / Layanan</h2>

<form method="GET" action="{{ route('admin.reports.services') }}" class="row g-2 align-items-end mb-3">
    <div class="col-sm-4 col-md-3">
        <label class="form-label small" for="category">Filter Kategori</label>
        <select name="category" id="category" class="form-select">
            <option value="">Semua kategori</option>
            @foreach ($categories as $c)
                <option value="{{ $c }}" @selected($category === $c)>{{ $c }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-dark">Tampilkan</button>
        <a href="{{ route('admin.reports.services.pdf', ['category' => $category]) }}" class="btn btn-danger">Export PDF</a>
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead class="table-light"><tr><th>No</th><th>Nama</th><th>Kategori</th><th>Deskripsi</th><th>Unggulan</th></tr></thead>
            <tbody>
            @forelse ($services as $s)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $s->name }}</td>
                    <td>{{ $s->category }}</td>
                    <td>{{ $s->description }}</td>
                    <td>{{ $s->is_featured ? 'Ya' : 'Tidak' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<p class="text-muted small mt-2">Total: {{ $services->count() }} layanan</p>
@endsection
