<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - RICH Entertainment</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
    <style>body { background: linear-gradient(135deg, #e68c06, #623b01fa); }</style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">
<div class="card border-0 shadow" style="width: 100%; max-width: 400px;">
    <div class="card-body p-4">
        <div class="text-center mb-4">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" height="48" class="mb-2">
            <h4 class="fw-bold mb-0">Login Admin</h4>
            <small class="text-muted">RICH Entertainment</small>
        </div>

        @if (session('success'))
            <div class="alert alert-success py-2">{{ session('success') }}</div>
        @endif

        <form action="{{ route('login.attempt') }}" method="POST" novalidate>
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror" autofocus>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>
            <button class="btn btn-warning w-100 fw-semibold">Masuk</button>
        </form>
        <div class="text-center mt-3"><a href="{{ route('home') }}" class="small">&larr; Kembali ke website</a></div>
    </div>
    <div class="text-center mt-3">
        <label for="" class="form-label">admin@rich.test / password123</label>
    </div>
</div>
</body>
</html>
