@extends('layouts.admin')
@section('title', 'Edit Foto')

@section('content')
<h2 class="fw-bold mb-3">Edit Foto Galeri</h2>
<div class="card border-0 shadow-sm"><div class="card-body">
    <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data" novalidate>
        @method('PUT')
        @include('admin.galleries._form')
    </form>
</div></div>
@endsection
