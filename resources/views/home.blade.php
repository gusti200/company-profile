@extends('layouts.app')
@section('title', 'Beranda -RICH Entertainment')

@section('content')
<section class="hero py-5">
    <div class="container py-5 text-center">
        <h1 class="display-4 fw-bold">Solusi Pengembanagan untuk Live Anda</h1>
        <p class="lead mb-4">Kami membantu kreator bertumbuh lewat pelayanan, dan bantuan yang berkualitas.</p>
        <a href="{{ route('services') }}" class="btn btn-light btn-lg">Lihat Layanan</a>
    </div>
</section>

<div class="container mt-5">
    <h2 class="text-center fw-bold mb-4">Layanan Unggulan</h2>
    <div class="row g-4">
        @foreach ($featured as $s)
            <div class="col-md-4">
                <div class="card card-service h-100 border-0 shadow-sm">
                    <img src="{{ asset($s->image) }}" class="card-img-top" alt="{{ $s->name }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $s->name }}</h5>
                        <p class="card-text text-muted">{{ $s->description }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
