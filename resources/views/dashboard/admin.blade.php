<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family:'Poppins', sans-serif;
    background: linear-gradient(135deg, #ffe6f0, #ffd1e8);
    display:flex;
}

/* ================= SIDEBAR ================= */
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

.dropdown-btn {
    width:100%;
    padding:14px;
    background:rgba(255,255,255,0.2);
    color:white;
    border:none;
    text-align:left;
    cursor:pointer;
    font-weight:600;
    border-radius:12px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    transition:all 0.3s ease;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.dropdown-btn:hover {
    background:rgba(255,255,255,0.35);
    transform: translateX(5px);
}

.dropdown-container {
    max-height:0;
    overflow:hidden;
    transition:0.4s ease;
    display:flex;
    flex-direction:column;
    margin-top:10px;
}

.dropdown-container a {
    padding:12px;
    margin:4px 0;
    text-decoration:none;
    color:white;
    border-radius:10px;
    transition:all 0.3s ease;
    font-size: 14px;
}

.dropdown-container a:hover {
    background:rgba(255,255,255,0.3);
    transform:translateX(8px);
}

.dropdown-container.show { max-height:600px; }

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

/* ================= MAIN CONTENT ================= */
.main {
    margin-left:280px;
    width:100%;
    padding: 20px;
}

header {
    background: linear-gradient(135deg, #ff66b2, #ff3385);
    padding:30px 40px;
    color:#fff;
    font-weight:700;
    font-size:32px;
    border-radius:20px;
    margin-bottom:30px;
    box-shadow: 0 8px 20px rgba(255,51,133,0.3);
    text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
}

.container {
    padding:0 20px;
}

h1 {
    color:#ff4da6;
    margin-bottom:30px;
    font-size: 36px;
    text-shadow: 2px 2px 4px rgba(255,77,166,0.15);
}

/* ================= STATS CARDS ================= */
.stats {
    display:flex;
    gap:25px;
    flex-wrap:wrap;
    margin-bottom: 40px;
}

.stats .card {
    flex: 1;
    min-width:220px;
    background: linear-gradient(135deg, #fff, #ffe6f0);
    padding:30px 25px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 10px 30px rgba(255,102,178,0.2);
    border: 2px solid #ff66b2;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stats .card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,102,178,0.1) 0%, transparent 70%);
    transition: all 0.5s ease;
}

.stats .card:hover {
    transform: translateY(-10px);
    box-shadow:0 15px 40px rgba(255,102,178,0.35);
}

.stats .card:hover::before {
    top: -30%;
    right: -30%;
}

.stats .card h3 {
    color: #ff3385;
    font-size: 18px;
    margin-bottom: 15px;
    font-weight: 600;
    position: relative;
    z-index: 1;
}

.stats .card p {
    font-size: 42px;
    font-weight: 700;
    color: #ff007f;
    margin: 0;
    position: relative;
    z-index: 1;
}

/* ================= TABLE ================= */
.table-container {
    background: white;
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(255,102,178,0.15);
}

.table-container h2 {
    color: #ff3385;
    margin-bottom: 25px;
    font-size: 26px;
    font-weight: 700;
}

table {
    width:100%;
    border-collapse:collapse;
    background:#fff;
    border-radius:15px;
    overflow:hidden;
}

table th, table td {
    padding:16px;
    text-align:left;
    border-bottom:1px solid #ffe6f0;
}

table th {
    background: linear-gradient(135deg, #ff66b2, #ff3385);
    color:white;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 13px;
    letter-spacing: 1px;
}

table tr:hover {
    background: #fff0f6;
    transition: all 0.3s ease;
}

table tr:last-child td {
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

.status.peminjaman {
    background: linear-gradient(135deg, #ffa500, #ff8c00);
    box-shadow: 0 4px 10px rgba(255,165,0,0.3);
}

.status.dikembalikan {
    background: linear-gradient(135deg, #4ade80, #22c55e);
    box-shadow: 0 4px 10px rgba(34,197,94,0.3);
}

.status.terlambat {
    background: linear-gradient(135deg, #f87171, #ef4444);
    box-shadow: 0 4px 10px rgba(239,68,68,0.3);
}
</style>
</head>
<body>

<!-- ================= SIDEBAR ================= -->
<div class="sidebar">
    <h2>📚 E-Librarya</h2>

    <button class="dropdown-btn">
        📂 Master Data
        <span class="arrow">▼</span>
    </button>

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

<!-- ================= MAIN CONTENT ================= -->
<div class="main">
    <header>
        Dashboard Admin
    </header>

    <div class="container">
        <h1>Selamat Datang, {{ auth()->user()->name }} 👋</h1>

        @php
        $totalBuku = \App\Models\Buku::sum('stok');
        $bukuDipinjam = \App\Models\Peminjaman::where('status','disetujui')->count();
        $bukuTersedia = $totalBuku - $bukuDipinjam;
        @endphp

        <!-- Statistik Sistem -->
        <div class="stats">
            <div class="card">
                <h3>👥 Total Anggota</h3>
                <p>{{ \App\Models\User::where('role','user')->count() }}</p>
            </div>
            <div class="card">
                <h3>📚 Total Buku</h3>
                <p>{{ $totalBuku }}</p>
            </div>
            <div class="card">
                <h3>✅ Buku Tersedia</h3>
                <p>{{ $bukuTersedia }}</p>
            </div>
        </div>

        <!-- Aktivitas Terbaru -->
        <div class="table-container">
            <h2>📋 Aktivitas Terbaru</h2>
            <table>
                <thead>
                    <tr>
                        <th>Nama Anggota</th>
                        <th>Judul Buku</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(\App\Models\Peminjaman::with('user','buku')->latest()->take(5)->get() as $p)
                    <tr>
                        <td>{{ $p->user?->name ?? '-' }}</td>
                        <td>{{ $p->buku?->judul ?? '-' }}</td>
                        <td>{{ $p->created_at->format('d/m/Y') }}</td>
                        <td>
                            @if($p->status == 'menunggu')
                                <span class="status peminjaman">⏳ Menunggu</span>
                            @elseif($p->status == 'disetujui')
                                <span class="status dikembalikan">✅ Disetujui</span>
                            @elseif($p->status == 'ditolak')
                                <span class="status terlambat">❌ Ditolak</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

<script>
document.querySelector(".dropdown-btn").addEventListener("click", function() {
    document.querySelector(".dropdown-container").classList.toggle("show");
});
</script>

</body>
</html>
