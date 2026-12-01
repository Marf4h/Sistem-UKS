<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Data Kunjungan UKS</title>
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
    <h1>Data Kunjungan UKS</h1>
    <p>Total {{ $kunjungan->count() }} kunjungan · Dicetak {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead><tr><th>No.</th><th>Tanggal</th><th>Nama Siswa</th><th>Kelas</th><th>Keluhan</th><th>Obat</th><th>Jumlah</th></tr></thead>
        <tbody>
            @forelse ($kunjungan as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->tanggal_kunjungan->format('d/m/Y H:i') }}</td>
                    <td>{{ $item->siswa?->nama ?? '—' }}</td>
                    <td>{{ $item->siswa?->kelas ?? '—' }}</td>
                    <td>{{ $item->keluhan }}</td>
                    <td>{{ $item->obat?->nama_obat ?? '—' }}</td>
                    <td>{{ $item->jumlah_obat }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Tidak ada data kunjungan.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
