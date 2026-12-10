@extends('layouts.admin')
@section('title', 'Tambah Artikel')

@section('content')
<h2 class="fw-bold mb-3">Tambah Artikel</h2>
<div class="card border-0 shadow-sm"><div class="card-body">
    <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @include('admin.articles._form')
    </form>
</div></div>
@endsection
