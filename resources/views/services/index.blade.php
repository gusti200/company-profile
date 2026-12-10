@extends('layouts.app')
@section('title', 'Layanan -RICH Entertainment')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold">Layanan Kami</h1>
        <p class="text-muted">Daftar layanan yang tersedia untuk mendukung perkembangan live Anda</p>
    </div>

    <div class="row g-4">
        @foreach ($services as $s)
            <div class="col-sm-6 col-lg-4">
                <div class="card card-service h-100 border-0 shadow-sm">
                    <img src="{{ asset($s->image) }}" class="card-img-top" alt="{{ $s->name }}">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $s->name }}</h5>
                        <p class="card-text text-muted flex-grow-1">{{ $s->description }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
