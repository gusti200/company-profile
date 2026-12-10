@extends('layouts.admin')
@section('title', 'Tambah Layanan')

@section('content')
<h2 class="fw-bold mb-3">Tambah Layanan</h2>
<div class="card border-0 shadow-sm"><div class="card-body">
    <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @include('admin.services._form')
    </form>
</div></div>
@endsection
