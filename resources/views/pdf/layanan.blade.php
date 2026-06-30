{{-- resources/views/pdf/layanan.blade.php --}}
{{-- SOAL 04: Template PDF menggunakan Dompdf (barryvdh/laravel-dompdf) --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"/>
    <title>Daftar Layanan – Kuchex Laundry</title>
    <style>
        /* Dompdf: gunakan CSS inline/embedded, hindari flexbox/grid */
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            color: #1f2a2e;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #0f766e;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 20px;
            margin: 0 0 4px;
            color: #0f766e;
        }
        .header p { margin: 0; color: #617177; font-size: 10px; }
        .meta {
            margin-bottom: 16px;
            font-size: 10px;
            color: #617177;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }
        th {
            background: #0f766e;
            color: #fff;
            padding: 8px 10px;
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        td {
            padding: 8px 10px;
            border-bottom: 1px solid #e6ddd2;
            vertical-align: top;
        }
        tr:nth-child(even) td { background: #f8f2ea; }
        .badge {
            background: #dcfce7;
            color: #14532d;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 700;
        }
        .footer {
            margin-top: 24px;
            border-top: 1px solid #e6ddd2;
            padding-top: 10px;
            font-size: 9px;
            color: #617177;
            text-align: center;
        }
        .total-row { font-weight: 700; background: #eef5f3; }
    </style>
</head>
<body>

<div class="header">
    <h1>🧺 KUCHEX LAUNDRY</h1>
    <p>Daftar Harga Layanan Laundry</p>
</div>

<div class="meta">
    Dicetak pada: {{ now()->format('d F Y, H:i') }} WIB &nbsp;|&nbsp; Total layanan aktif: {{ $layanans->count() }}
</div>

<table>
    <thead>
        <tr>
            <th width="5%">#</th>
            <th width="28%">Nama Layanan</th>
            <th width="15%">Kategori</th>
            <th width="15%">Harga</th>
            <th width="10%">Satuan</th>
            <th width="12%">Estimasi</th>
            <th width="15%">Keterangan</th>
        </tr>
    </thead>
    <tbody>
    @foreach($layanans as $i => $l)
    <tr>
        <td>{{ $i + 1 }}</td>
        <td><strong>{{ $l->nama_layanan }}</strong></td>
        <td><span class="badge">{{ $l->label_kategori }}</span></td>
        <td>Rp {{ number_format($l->harga_efektif, 0, ',', '.') }}</td>
        <td>per {{ $l->satuan }}</td>
        <td>{{ $l->estimasi_hari == 0 ? 'Selesai 6 Jam' : $l->estimasi_hari . ' Hari' }}</td>
        <td>{{ $l->keterangan ?? '-' }}</td>
    </tr>
    @endforeach
    </tbody>
</table>

<div class="footer">
    Dokumen ini digenerate otomatis oleh sistem Kuchex Laundry menggunakan Dompdf (barryvdh/laravel-dompdf).<br/>
    Harga dapat berubah sewaktu-waktu. Hubungi kami untuk info lebih lanjut.
</div>

</body>
</html>
