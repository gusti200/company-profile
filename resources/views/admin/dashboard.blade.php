@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<h2 class="fw-bold mb-1">Dashboard</h2>
<p class="text-muted mb-4">Selamat datang, {{ auth()->user()->name }}.</p>

<div class="row g-3 mb-4">
    @php
        $cards = [
            ['Artikel', $totalArticles, 'primary'],
            ['Produk / Layanan', $totalServices, 'success'],
            ['Layanan Unggulan', $featuredServices, 'warning'],
            ['Foto Galeri', $totalGalleries, 'info'],
        ];
    @endphp
    @foreach ($cards as [$label, $total, $color])
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm border-start border-4 border-{{ $color }}">
                <div class="card-body">
                    <div class="text-muted small">{{ $label }}</div>
                    <div class="fs-2 fw-bold">{{ $total }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Menu Pengelolaan</div>
            <div class="list-group list-group-flush">
                <a class="list-group-item list-group-item-action" href="{{ route('admin.articles.index') }}">Kelola Artikel / Berita</a>
                <a class="list-group-item list-group-item-action" href="{{ route('admin.services.index') }}">Kelola Produk / Layanan</a>
                <a class="list-group-item list-group-item-action" href="{{ route('admin.galleries.index') }}">Kelola Galeri</a>
                <a class="list-group-item list-group-item-action" href="{{ route('admin.profile.edit') }}">Edit Profil Perusahaan</a>
                <a class="list-group-item list-group-item-action" href="{{ route('admin.reports.services') }}">Laporan Layanan (PDF)</a>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Artikel Terbaru</div>
            <ul class="list-group list-group-flush">
                @forelse ($latestArticles as $a)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $a->title }}</span>
                        <small class="text-muted">{{ $a->created_at->format('d M Y') }}</small>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada artikel.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
