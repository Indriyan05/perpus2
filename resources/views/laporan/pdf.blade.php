<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan E-Librarya</title>
<style>
body { font-family: Arial, sans-serif; font-size:12px; }
h2,h3 { text-align:center; margin:5px 0; }
table { width:100%; border-collapse: collapse; margin-bottom:20px; }
th, td { border:1px solid #000; padding:6px; text-align:center; }
th { background:#eee; }
</style>
</head>
<body>

<h2>Laporan E-Librarya</h2>
<p style="text-align:center;">Tanggal Cetak: {{ date('d-m-Y') }}</p>

<h3>Peminjaman</h3>
<table>
<tr>
<th>No</th>
<th>User</th>
<th>Buku</th>
<th>Tanggal Pinjam</th>
<th>Tanggal Kembali</th>
<th>Status</th>
</tr>
@forelse($peminjamans as $p)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $p->user->name ?? '-' }}</td>
<td>{{ $p->buku->judul ?? '-' }}</td>
<td>{{ $p->tanggal_pinjam }}</td>
<td>{{ $p->tanggal_kembali }}</td>
<td>{{ $p->status }}</td>
</tr>
@empty
<tr><td colspan="6">Tidak ada data peminjaman</td></tr>
@endforelse
</table>

<h3>Pengembalian</h3>
<table>
<tr>
<th>No</th>
<th>User</th>
<th>Buku</th>
<th>Tanggal Pinjam</th>
<th>Tanggal Kembali</th>
<th>Tanggal Pengembalian</th>
<th>Status</th>
</tr>
@forelse($pengembalians as $p)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $p->user->name ?? '-' }}</td>
<td>{{ $p->buku->judul ?? '-' }}</td>
<td>{{ $p->tanggal_pinjam }}</td>
<td>{{ $p->tanggal_kembali }}</td>
<td>{{ $p->tanggal_pengembalian ?? '-' }}</td>
<td>{{ $p->status }}</td>
</tr>
@empty
<tr><td colspan="7">Tidak ada data pengembalian</td></tr>
@endforelse
</table>

<h3>Buku</h3>
<table>
<tr>
<th>No</th>
<th>Judul</th>
<th>Penulis</th>
<th>Stok</th>
</tr>
@forelse($bukus as $b)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $b->judul }}</td>
<td>{{ $b->penulis }}</td>
<td>{{ $b->stok }}</td>
</tr>
@empty
<tr><td colspan="4">Tidak ada data buku</td></tr>
@endforelse
</table>

</body>
</html>