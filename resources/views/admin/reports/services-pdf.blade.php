<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Layanan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h2 { margin: 0; }
        .sub { color: #666; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 6px; vertical-align: top; }
        th { background: #e68c06; color: #fff; text-align: left; }
        .center { text-align: center; }
        .foot { margin-top: 12px; color: #666; }
    </style>
</head>
<body>
    <h2>Laporan Produk / Layanan</h2>
    <div class="sub">
        RICH Entertainment &middot; Dicetak: {{ $printedAt }}
        @if ($category) &middot; Kategori: {{ $category }} @endif
    </div>

    <table>
        <thead>
            <tr><th class="center" style="width:30px">No</th><th>Nama</th><th>Kategori</th><th>Deskripsi</th><th class="center">Unggulan</th></tr>
        </thead>
        <tbody>
        @forelse ($services as $s)
            <tr>
                <td class="center">{{ $loop->iteration }}</td>
                <td>{{ $s->name }}</td>
                <td>{{ $s->category }}</td>
                <td>{{ $s->description }}</td>
                <td class="center">{{ $s->is_featured ? 'Ya' : 'Tidak' }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="center">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="foot">Total: {{ $services->count() }} layanan</div>
</body>
</html>
