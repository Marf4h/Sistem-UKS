<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Data Obat UKS</title>
    <style>
        @page { margin: 24px; }
        body { font-family: DejaVu Sans, sans-serif; color: #011627; font-size: 10px; }
        h1 { margin: 0 0 4px; font-size: 20px; }
        p { margin: 0 0 16px; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; border: 1px solid #cbd5e1; text-align: left; }
        th { background: #011627; color: #fff; }
        tr:nth-child(even) { background: #f1f5f9; }
    </style>
</head>
<body>
    <h1>Data Obat &amp; P3K</h1>
    <p>Total {{ $obat->count() }} jenis · Dicetak {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead><tr><th>No.</th><th>Nama Obat</th><th>Kategori</th><th>Stok</th><th>Satuan</th><th>Kedaluwarsa</th></tr></thead>
        <tbody>
            @forelse ($obat as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->nama_obat }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->jumlah_stok }}</td>
                    <td>{{ $item->satuan }}</td>
                    <td>{{ $item->tanggal_kadaluarsa?->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Tidak ada data obat.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
