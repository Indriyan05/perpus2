<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Riwayat Peminjaman Saya</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
* { margin:0; padding:0; box-sizing:border-box; }

body { 
    font-family: 'Poppins', sans-serif; 
    background: linear-gradient(135deg, #ffe6f0, #ffd1e8);
    margin:0; 
    display:flex; 
}

.sidebar { 
    width:260px; 
    min-height:100vh; 
    background:linear-gradient(180deg,#ff66b2,#ff3385); 
    padding:25px; 
    color:white; 
    position:fixed; 
    display:flex; 
    flex-direction:column;
    box-shadow: 5px 0 20px rgba(0,0,0,0.15);
}

.sidebar h2 { 
    text-align:center; 
    margin-bottom:40px;
    font-size: 24px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
}

.sidebar a { 
    display:block; 
    color:white; 
    text-decoration:none; 
    padding:14px 18px; 
    margin-bottom:10px; 
    border-radius:12px; 
    transition:all 0.3s ease;
    font-size: 14px;
    font-weight: 500;
}

.sidebar a:hover { 
    background:rgba(255,255,255,0.25); 
    transform:translateX(8px); 
}

.sidebar a.active {
    background:rgba(255,255,255,0.35);
}

.logout { margin-top:auto; }

.logout button { 
    width:100%; 
    padding:14px; 
    background:white; 
    color:#ff3385; 
    border:none; 
    border-radius:12px; 
    font-weight:700; 
    cursor:pointer; 
    transition:all 0.3s ease;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    font-size: 15px;
}

.logout button:hover { 
    background:#ffe6f0; 
    transform:scale(1.05); 
}

.main { 
    margin-left:280px; 
    width:100%; 
    padding:30px 40px; 
}

.page-header {
    background: linear-gradient(135deg, #ff4fa3, #ff007f);
    color: white;
    padding: 30px 35px;
    border-radius: 20px;
    margin-bottom: 35px;
    box-shadow: 0 10px 30px rgba(255, 79, 163, 0.3);
    display: flex;
    align-items: center;
    gap: 15px;
}

.page-header h2 {
    font-size: 32px;
    font-weight: 700;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
}

.btn-tambah {
    background: linear-gradient(135deg, #4ade80, #22c55e);
    color: white;
    padding: 12px 30px;
    border-radius: 25px;
    text-decoration: none;
    display: inline-block;
    font-weight: 600;
    margin-bottom: 25px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(34,197,94,0.3);
}

.btn-tambah:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(34,197,94,0.4);
}

.alert-success {
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    color: #065f46;
    padding: 15px 20px;
    border-radius: 15px;
    margin-bottom: 25px;
    border-left: 4px solid #22c55e;
    font-weight: 600;
}

.info-box {
    background: linear-gradient(135deg, #dbeafe, #bfdbfe);
    border-left: 4px solid #3b82f6;
    padding: 15px 20px;
    border-radius: 12px;
    margin-bottom: 25px;
    color: #1e40af;
    box-shadow: 0 4px 10px rgba(59, 130, 246, 0.15);
}

.info-box::before {
    content: 'ℹ️ ';
    margin-right: 8px;
    font-size: 16px;
}

.table-container {
    background: white;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 10px 30px rgba(255,102,178,0.15);
    overflow-x: auto;
}

table { 
    width:100%; 
    border-collapse:collapse;
}

table th, table td { 
    text-align:center; 
    vertical-align:middle;
    padding: 15px;
    border-bottom: 1px solid #ffe6f0;
}

table th {
    background: linear-gradient(135deg, #ff66b2, #ff3385);
    color: white;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 13px;
    letter-spacing: 0.5px;
    border: none;
}

table tr:hover {
    background: #fff0f6;
    transition: all 0.3s ease;
}

table tr:last-child td {
    border-bottom: none;
}

.status-badge {
    padding: 8px 18px;
    border-radius: 20px;
    color: white;
    font-weight: 600;
    font-size: 13px;
    display: inline-block;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-menunggu {
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
    box-shadow: 0 4px 10px rgba(251,191,36,0.3);
}

.status-disetujui {
    background: linear-gradient(135deg, #4ade80, #22c55e);
    box-shadow: 0 4px 10px rgba(34,197,94,0.3);
}

.status-ditolak {
    background: linear-gradient(135deg, #f87171, #ef4444);
    box-shadow: 0 4px 10px rgba(239,68,68,0.3);
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #999;
}

.empty-state .icon {
    font-size: 80px;
    margin-bottom: 20px;
    opacity: 0.5;
}

.empty-state h3 {
    font-size: 24px;
    color: #666;
    margin-bottom: 10px;
}

.empty-state p {
    font-size: 14px;
    margin-bottom: 25px;
}
</style>
</head>
<body>

<div class="sidebar">
    <h2>📚 E-Librarya</h2>

    <a href="{{ route('dashboard.user') }}">🏠 Dashboard</a>
    <a href="{{ route('peminjaman.user') }}" class="active">📥 Riwayat Peminjaman</a>
    <a href="{{ route('pengembalian.index') }}">📤 Riwayat Pengembalian</a>
    <a href="{{ route('ulasan.index') }}">⭐ Ulasan</a>

    <div class="logout">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">🚪 Logout</button>
        </form>
    </div>
</div>

<div class="main">
    <div class="page-header">
        <span style="font-size: 50px;">📥</span>
        <h2>Riwayat Peminjaman</h2>
    </div>

    <a href="{{ route('peminjaman.create') }}" class="btn-tambah">+ Ajukan Peminjaman Baru</a>

    @if(session('success'))
        <div class="alert-success">✅ {{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div style="background: linear-gradient(135deg, #fee2e2, #fecaca); color: #991b1b; padding: 15px 20px; border-radius: 15px; margin-bottom: 25px; border-left: 4px solid #ef4444; font-weight: 600;">
            ❌ {{ session('error') }}
        </div>
    @endif

    <div class="info-box">
        Ini adalah riwayat peminjaman buku Anda. Status "Menunggu" berarti peminjaman Anda sedang diproses oleh admin/petugas. Anda akan mendapat notifikasi jika peminjaman disetujui atau ditolak.
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $key => $p)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td style="font-weight:600;">{{ $p->buku->judul ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}</td>
                    <td>
                        @if($p->status == 'menunggu')
                            <span class="status-badge status-menunggu">⏳ Menunggu</span>
                        @elseif($p->status == 'disetujui')
                            <span class="status-badge status-disetujui">✅ Disetujui</span>
                        @else
                            <span class="status-badge status-ditolak">❌ Ditolak</span>
                        @endif
                    </td>
                    <td>
                        @if($p->status == 'menunggu')
                            <span style="color:#f59e0b;font-weight:600;">Menunggu konfirmasi admin</span>
                            <form action="{{ route('peminjaman.destroy', $p->id) }}" method="POST" style="display:inline;margin-top:8px;" onsubmit="return confirm('Yakin ingin membatalkan peminjaman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background:linear-gradient(135deg,#f87171,#ef4444);color:white;border:none;padding:6px 16px;border-radius:15px;cursor:pointer;font-weight:600;font-size:12px;margin-left:8px;transition:all 0.3s ease;box-shadow:0 4px 10px rgba(239,68,68,0.3);" onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 15px rgba(239,68,68,0.4)'" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 10px rgba(239,68,68,0.3)'">
                                    🗑️ Batalkan
                                </button>
                            </form>
                        @elseif($p->status == 'disetujui')
                            <span style="color:#22c55e;font-weight:600;">Peminjaman disetujui</span>
                        @else
                            <span style="color:#ef4444;font-weight:600;">Peminjaman ditolak</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <div class="icon">📚</div>
                            <h3>Belum Ada Peminjaman</h3>
                            <p>Anda belum pernah mengajukan peminjaman buku. Mulai pinjam buku sekarang!</p>
                            <a href="{{ route('peminjaman.create') }}" class="btn-tambah">+ Ajukan Peminjaman</a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
