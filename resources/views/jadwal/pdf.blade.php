<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Jadwal Kereta Api</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h2 { margin: 0; }
        .header p { margin: 4px 0 0; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 7px 8px; text-align: left; }
        th { background-color: #212529; color: #fff; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        img { width: 65px; height: 45px; object-fit: cover; }
        .footer { margin-top: 25px; text-align: right; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA JADWAL KERETA API</h2>
        <p>UAS Praktikum Rekayasa Web - Program Studi Sistem Informasi - Universitas Pamulang</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Jadwal</th>
                <th>Gambar</th>
                <th>Nama Kereta</th>
                <th>Stasiun Awal</th>
                <th>Stasiun Tujuan</th>
                <th>Harga</th>
                <th>Waktu Keberangkatan</th>
                <th>Waktu Kedatangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jadwals as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $item->id_jadwal }}</td>
                <td>
                    @if($item->gambar && file_exists(public_path('storage/' . $item->gambar)))
                        <img src="{{ public_path('storage/' . $item->gambar) }}" alt="Gambar">
                    @else
                        -
                    @endif
                </td>
                <td>{{ $item->nama_kereta }}</td>
                <td>{{ $item->stasiun_awal }}</td>
                <td>{{ $item->stasiun_tujuan }}</td>
                <td>Rp {{ number_format((int) ($item->harga ?? 0), 0, ',', '.') }}</td>
                <td>{{ $item->waktu_keberangkatan->format('d-m-Y H:i') }}</td>
                <td>{{ $item->waktu_kedatangan->format('d-m-Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d-m-Y H:i') }} | Feliskha Dwi Anindi (251011700445)
    </div>
</body>
</html>