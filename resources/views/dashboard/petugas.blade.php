<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Petugas</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family:'Poppins',sans-serif;
    display:flex;
    min-height:100vh;
    background: linear-gradient(135deg, #ffe6f0, #ffd1e8);
}

/* ================= SIDEBAR ================= */
.sidebar {
    width:250px;
    min-height:100vh;
    background:linear-gradient(180deg,#ff4fa3,#ff007f);
    color:white;
    display:flex;
    flex-direction:column;
    padding:20px;
    position: fixed;
    box-shadow: 5px 0 20px rgba(0,0,0,0.15);
}

.sidebar h2 {
    text-align:center;
    margin-bottom:30px;
    font-size: 22px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    color: white;
}

.sidebar a {
    text-decoration:none;
    color:white;
    padding:14px;
    margin-bottom:10px;
    display:block;
    border-radius:10px;
    transition:all 0.3s ease;
    font-size: 14px;
    font-weight: 500;
}

.sidebar a:hover {
    background:rgba(255,255,255,0.25);
    transform: translateX(8px);
}

.sidebar form {
    margin-top:auto;
}

.sidebar form button {
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    font-weight:700;
    background:white;
    color:#ff007f;
    cursor:pointer;
    transition:all 0.3s ease;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    font-size: 15px;
}

.sidebar form button:hover {
    background:#ffe6f0;
    transform:scale(1.05);
}

/* ================= MAIN CONTENT ================= */
.content {
    flex:1;
    display:flex;
    flex-direction:column;
    margin-left: 270px;
    padding: 20px;
}

.topbar {
    background: linear-gradient(135deg, #ff4fa3, #ff007f);
    padding:25px 30px;
    color:white;
    font-weight:700;
    font-size:28px;
    border-radius: 20px;
    margin-bottom: 30px;
    box-shadow: 0 8px 20px rgba(255,79,163,0.3);
    text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
}

.main {
    padding:0 10px;
    flex:1;
}

h2 {
    margin-bottom:30px;
    color:#ff007f;
    font-size: 32px;
    text-shadow: 2px 2px 4px rgba(255,0,127,0.15);
}

/* ================= CARDS ================= */
.cards {
    display:flex;
    flex-wrap:wrap;
    gap:25px;
    margin-bottom: 40px;
}

.card {
    flex:1 1 220px;
    background: linear-gradient(135deg, #fff, #ffe6f0);
    padding:30px 25px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 10px 30px rgba(255,79,163,0.2);
    border: 2px solid #ff4fa3;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,79,163,0.1) 0%, transparent 70%);
    transition: all 0.5s ease;
}

.card:hover {
    transform: translateY(-10px);
    box-shadow:0 15px 40px rgba(255,79,163,0.35);
}

.card:hover::before {
    top: -30%;
    right: -30%;
}

.card h3 {
    color:#ff007f;
    margin-bottom:15px;
    font-size: 18px;
    font-weight: 600;
    position: relative;
    z-index: 1;
}

.card p {
    font-size:42px;
    font-weight:700;
    color:#ff4fa3;
    position: relative;
    z-index: 1;
}

/* ================= AKTIVITAS TERBARU ================= */
.activity-box {
    background: white;
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(255,79,163,0.15);
}

.activity-box h3 {
    color: #ff007f;
    margin-bottom: 25px;
    font-size: 24px;
    font-weight: 700;
}

table {
    width:100%;
    border-collapse:collapse;
}

thead {
    background: linear-gradient(135deg, #ff4fa3, #ff007f);
    color:white;
}

th, td {
    padding:15px;
    text-align:center;
    border-bottom: 1px solid #ffe6f0;
}

th {
    font-weight: 600;
    text-transform: uppercase;
    font-size: 13px;
    letter-spacing: 0.5px;
}

tr:hover {
    background: #fff0f6;
    transition: all 0.3s ease;
}

tr:last-child td {
    border-bottom: none;
}

.status {
    padding:8px 18px;
    border-radius:20px;
    color:white;
    font-weight:600;
    font-size: 13px;
    display: inline-block;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status.menunggu {
    background: linear-gradient(135deg, #ffa500, #ff8c00);
    box-shadow: 0 4px 10px rgba(255,165,0,0.3);
}

.status.disetujui {
    background: linear-gradient(135deg, #4ade80, #22c55e);
    box-shadow: 0 4px 10px rgba(34,197,94,0.3);
}

.status.ditolak {
    background: linear-gradient(135deg, #f87171, #ef4444);
    box-shadow: 0 4px 10px rgba(239,68,68,0.3);
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>📚 E-Librarya</h2>
    <a href="{{ route('dashboard.petugas') }}">🏠 Dashboard</a>
    <a href="{{ route('buku.index') }}">📖 Data Buku</a>
    <a href="{{ route('peminjaman.index') }}">📚 Data Peminjaman</a>
    <a href="{{ route('pengembalian.index') }}">🔄 Data Pengembalian</a>
    <a href="{{ route('laporan.index') }}">📊 Laporan</a>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">🚪 Logout</button>
    </form>
</div>

<!-- MAIN CONTENT -->
<div class="content">
    <div class="topbar">Dashboard Petugas</div>
    
    <div class="main">
        <h2>Selamat Datang👋</h2>

        <!-- CARDS -->
        <div class="cards">
            <div class="card">
                <h3>📚 Total Buku</h3>
                <p>{{ $totalBuku }}</p>
            </div>
            <div class="card">
                <h3>📥 Total Peminjaman</h3>
                <p>{{ $totalPeminjaman }}</p>
            </div>
            <div class="card">
                <h3>📤 Total Pengembalian</h3>
                <p>{{ $totalPengembalian }}</p>
            </div>
        </div>

        <!-- AKTIVITAS TERBARU -->
        <div class="activity-box">
            <h3>📋 Aktivitas Peminjaman Terbaru</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nama User</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(\App\Models\Peminjaman::with('user','buku')->latest()->take(5)->get() as $p)
                    <tr>
                        <td style="font-weight:600;">{{ $p->user?->name ?? '-' }}</td>
                        <td>{{ $p->buku?->judul ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
                        <td>
                            @if($p->status == 'menunggu')
                                <span class="status menunggu">⏳ Menunggu</span>
                            @elseif($p->status == 'disetujui')
                                <span class="status disetujui">✅ Disetujui</span>
                            @else
                                <span class="status ditolak">❌ Ditolak</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align:center;padding:30px;color:#999;font-style:italic;">
                            Belum ada aktivitas peminjaman
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
