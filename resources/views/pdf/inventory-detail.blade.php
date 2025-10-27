<!DOCTYPE html>
<html>
<head>
    <title>Detail Inventaris</title>
    <style>
        body { font-family: sans-serif; }
        h1 { color: #005EA2; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Detail Barang: {{ $inventory->item_name }}</h1>
    <table>
        <tr><th width="30%">Kode Inventaris</th><td>{{ $inventory->inventory_code }}</td></tr>
        <tr><th>Kategori</th><td>{{ $inventory->category->name }}</td></tr>
        <tr><th>Jumlah & Satuan</th><td>{{ $inventory->quantity }} {{ $inventory->unit }}</td></tr>
        <tr><th>Kondisi</th><td>{{ $inventory->condition }}</td></tr>
        <tr><th>Lokasi Spesifik</th><td>{{ $inventory->specific_location }}</td></tr>
        <tr><th>Tanggal Perolehan</th><td>{{ \Carbon\Carbon::parse($inventory->purchase_date)->format('d F Y') }}</td></tr>
        <tr><th>Deskripsi</th><td>{{ $inventory->description ?? '-' }}</td></tr>
    </table>
</body>
</html>