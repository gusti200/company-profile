@extends('layouts.admin')
@section('title', 'Tambah Foto')

@section('content')
<h2 class="fw-bold mb-3">Tambah Foto Galeri</h2>
<div class="card border-0 shadow-sm"><div class="card-body">
    <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @include('admin.galleries._form')
    </form>
</div></div>
@endsection
