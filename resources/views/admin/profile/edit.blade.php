@extends('layouts.admin')
@section('title', 'Profil Perusahaan')

@section('content')
<h2 class="fw-bold mb-3">Profil Perusahaan</h2>
<div class="card border-0 shadow-sm"><div class="card-body">
    <form action="{{ route('admin.profile.update') }}" method="POST" novalidate>
        @csrf @method('PUT')

        @php
            $fields = [
                ['name', 'Nama Perusahaan', 'text'],
                ['tagline', 'Tagline', 'text'],
                ['address', 'Alamat', 'text'],
                ['phone', 'Telepon', 'text'],
                ['email', 'Email', 'email'],
            ];
            $areas = [['about', 'Tentang Perusahaan'], ['vision', 'Visi'], ['mission', 'Misi']];
        @endphp

        <div class="row">
            @foreach ($fields as [$f, $label, $type])
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="{{ $f }}">{{ $label }}</label>
                    <input type="{{ $type }}" id="{{ $f }}" name="{{ $f }}" value="{{ old($f, $profile->$f) }}"
                           class="form-control @error($f) is-invalid @enderror">
                    @error($f) <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            @endforeach
        </div>
        @foreach ($areas as [$f, $label])
            <div class="mb-3">
                <label class="form-label" for="{{ $f }}">{{ $label }}</label>
                <textarea id="{{ $f }}" name="{{ $f }}" rows="3"
                          class="form-control @error($f) is-invalid @enderror">{{ old($f, $profile->$f) }}</textarea>
                @error($f) <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        @endforeach
        <button class="btn btn-warning">Simpan Perubahan</button>
    </form>
</div></div>
@endsection
