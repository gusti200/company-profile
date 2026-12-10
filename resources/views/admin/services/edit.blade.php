@extends('layouts.admin')
@section('title', 'Edit Layanan')

@section('content')
<h2 class="fw-bold mb-3">Edit Layanan</h2>
<div class="card border-0 shadow-sm"><div class="card-body">
    <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data" novalidate>
        @method('PUT')
        @include('admin.services._form')
    </form>
</div></div>
@endsection
