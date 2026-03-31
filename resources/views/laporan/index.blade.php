<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan E-Librarya</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #ffe6f0, #ffd1e8); margin:0; display:flex;}
.sidebar { width:260px; min-height:100vh; background:linear-gradient(180deg,#ff66b2,#ff3385); padding:25px; color:white; position:fixed; display:flex; flex-direction:column; box-shadow: 5px 0 20px rgba(0,0,0,0.15);}
.sidebar h2 { text-align:center; margin-bottom:40px; font-size: 24px; text-shadow: 2px 2px 4px rgba(0,0,0,0.2);}
.dropdown-btn { width:100%; padding:14px; background:rgba(255,255,255,0.2); color:white; border:none; text-align:left; cursor:pointer; font-weight:600; border-radius:12px; display:flex; justify-content:space-between; align-items:center; transition:all 0.3s ease; box-shadow: 0 4px 6px rgba(0,0,0,0.1);}
.dropdown-btn:hover { background:rgba(255,255,255,0.35); transform: translateX(5px);}
.dropdown-container { max-height:0; overflow:hidden; transition:0.4s ease; display:flex; flex-direction:column; margin-top:10px;}
.dropdown-container a { padding:12px; margin:4px 0; text-decoration:none; color:white; border-radius:10px; transition:all 0.3s ease; font-size: 14px;}
.dropdown-container a:hover { background:rgba(255,255,255,0.3); transform:translateX(8px);}
.dropdown-container.show { max-height:600px; }
.logout { margin-top:auto; }
.logout button { width:100%; padding:14px; background:white; color:#ff3385; border:none; border-radius:12px; font-weight:700; cursor:pointer; transition:all 0.3s ease; box-shadow: 0 4px 10px rgba(0,0,0,0.15); font-size: 15px;}
.logout button:hover { background:#ffe6f0; transform:scale(1.05);}
.main { margin-left:280px; width:100%; padding:30px 40px;}
.main h2 { color: #ff3385; font-size: 32px; margin-bottom: 30px; text-shadow: 2px 2px 4px rgba(255,51,133,0.15);}
.btn-download { background: linear-gradient(135deg, #4ade80, #22c55e); color: white; padding: 12px 30px; border-radius: 25px; text-decoration: none; display: inline-block; font-weight: 600; margin-bottom: 30px; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(34,197,94,0.3);}
.btn-download:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(34,197,94,0.4);}
.section-title { color: #ff3385; font-size: 24px; font-weight: 700; margin: 30px 0 20px 0; display: flex; align-items: center; gap: 10px;}
.table-container { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 10px 30px rgba(255,102,178,0.15); overflow-x: auto; margin-bottom: 30px;}
table { width:100%; border-collapse:collapse;}
table th, table td { text-align:center; vertical-align:middle; padding: 15px; border-bottom: 1px solid #ffe6f0;}
table th { background: linear-gradient(135deg, #ff66b2, #ff3385); color: white; font-weight: 600; text-transform: uppercase; font-size: 13px; letter-spacing: 0.5px; border: none;}
table tr:hover { background: #fff0f6; transition: all 0.3s ease;}
table tr:last-child td { border-bottom: none;}
.status-badge { padding: 6px 16px; border-radius: 20px; color: white; font-weight: 600; font-size: 12px; display: inline-block;}
.status-menunggu { background: linear-gradient(135deg, #fbbf24, #f59e0b); box-shadow: 0 4px 10px rgba(251,191,36,0.3);}
.status-disetujui { background: linear-gradient(135deg, #4ade80, #22c55e); box-shadow: 0 4px 10px rgba(34,197,94,0.3);}
.status-ditolak { background: linear-gradient(135deg, #f87171, #ef4444); box-shadow: 0 4px 10px rgba(239,68,68,0.3);}
.status-sudah { background: linear-gradient(135deg, #4ade80, #22c55e); box-shadow: 0 4px 10px rgba(34,197,94,0.3);}
.status-belum { background: linear-gradient(135deg, #fbbf24, #f59e0b); box-shadow: 0 4px 10px rgba(251,191,36,0.3);}
.badge-stok { background: linear-gradient(135deg, #4ade80, #22c55e); color: white; padding: 6px 16px; border-radius: 20px; font-weight: 600; font-size: 14px; display: inline-block; box-shadow: 0 4px 10px rgba(34,197,94,0.3);}
</style>
</head>
<body>

<div class="sidebar">
    <h2>📚 E-Librarya</h2>
    <button class="dropdown-btn">📂 Master Data <span>▼</span></button>
    <div class="dropdown-container">
        <a href="{{ route('buku.index') }}">📖 Data Buku</a>
        <a href="{{ route('user.index') }}">👤 Data User</a>
        <a href="{{ route('petugas.index') }}">🧑‍💼 Data Petugas</a>
        <a href="{{ route('kategori.index') }}">🏷 Data Kategori</a>
        <a href="{{ route('peminjaman.index') }}">📥 Data Peminjaman</a>
        <a href="{{ route('pengembalian.index') }}">📤 Data Pengembalian</a>
        <a href="{{ route('ulasan.index') }}">⭐ Data Ulasan</a>
        <a href="{{ route('laporan.index') }}">📊 Laporan</a>
    </div>
    <div class="logout">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">🚪 Logout</button>
        </form>
    </div>
</div>

<div class="main">
    <h2>📊 Laporan E-Librarya</h2>
    
    <a href="{{ route('laporan.pdf') }}" class="btn-download">📥 Download PDF</a>

    <h3 class="section-title">📥 Data Peminjaman</h3>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td style="font-weight:600;">{{ $p->user->name ?? '-' }}</td>
                    <td>{{ $p->buku->judul ?? '-' }}</td>
                    <td>{{ $p->tanggal_pinjam }}</td>
                    <td>{{ $p->tanggal_kembali }}</td>
                    <td>
                        @if($p->status == 'menunggu')
                            <span class="status-badge status-menunggu">Menunggu</span>
                        @elseif($p->status == 'disetujui')
                            <span class="status-badge status-disetujui">Disetujui</span>
                        @else
                            <span class="status-badge status-ditolak">Ditolak</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:30px;color:#999;font-style:italic;">Tidak ada data peminjaman</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h3 class="section-title">📤 Data Pengembalian</h3>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Tanggal Pengembalian</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengembalians as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td style="font-weight:600;">{{ $p->user->name ?? '-' }}</td>
                    <td>{{ $p->buku->judul ?? '-' }}</td>
                    <td>{{ $p->tanggal_pinjam }}</td>
                    <td>{{ $p->tanggal_kembali }}</td>
                    <td>{{ $p->tanggal_pengembalian ?? '-' }}</td>
                    <td>
                        @if($p->status == 'sudah dikembalikan')
                            <span class="status-badge status-sudah">Sudah Dikembalikan</span>
                        @else
                            <span class="status-badge status-belum">Belum Dikembalikan</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:30px;color:#999;font-style:italic;">Tidak ada data pengembalian</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h3 class="section-title">📖 Data Buku</h3>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bukus as $b)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td style="font-weight:600;">{{ $b->judul }}</td>
                    <td>{{ $b->penulis }}</td>
                    <td><span class="badge-stok">{{ $b->stok }}</span></td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center;padding:30px;color:#999;font-style:italic;">Tidak ada data buku</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<script>
document.querySelector(".dropdown-btn").addEventListener("click", function() {
    document.querySelector(".dropdown-container").classList.toggle("show");
});
</script>

</body>
</html>
