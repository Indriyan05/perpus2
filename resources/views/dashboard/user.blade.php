<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard User</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family:'Poppins',sans-serif;
    display:flex;
    background: linear-gradient(135deg, #ffe6f0, #ffd1e8);
}

/* ================= SIDEBAR ================= */
.sidebar {
    width:240px;
    min-height:100vh;
    background:linear-gradient(180deg,#ff4fa3,#ff007f);
    color:white;
    padding:20px;
    position: fixed;
    box-shadow: 5px 0 20px rgba(0,0,0,0.15);
}

.sidebar h2 {
    text-align:center;
    margin-bottom:30px;
    font-size: 22px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
}

.sidebar a {
    display:block;
    color:white;
    text-decoration:none;
    padding:14px;
    margin-bottom:10px;
    border-radius:10px;
    transition:all 0.3s ease;
    font-size:14px;
    font-weight: 500;
}

.sidebar a:hover {
    background:rgba(255,255,255,0.25);
    transform: translateX(8px);
}

.logout {
    margin-top:30px;
}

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
}

.logout button:hover {
    background:#ffe6f0;
    transform:scale(1.05);
}

/* ================= CONTENT ================= */
.content {
    flex:1;
    margin-left: 260px;
    padding: 20px;
}

.topbar {
    background: linear-gradient(135deg, #ff4fa3, #ff007f);
    color:white;
    padding:25px 30px;
    font-weight:700;
    font-size:28px;
    border-radius: 20px;
    margin-bottom: 30px;
    box-shadow: 0 8px 20px rgba(255,79,163,0.3);
    text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
}

.main {
    padding:0 10px;
}

.main h1 {
    color:#ff007f;
    margin-bottom:30px;
    font-size: 32px;
    text-shadow: 2px 2px 4px rgba(255,0,127,0.15);
}

/* ================= CARD ================= */
.cards {
    display:flex;
    gap:20px;
    margin-bottom:40px;
    flex-wrap: wrap;
}

.card {
    flex: 1;
    min-width: 200px;
    background: linear-gradient(135deg, #fff, #ffe6f0);
    padding:30px 20px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 10px 30px rgba(255,79,163,0.2);
    border: 2px solid #ff4fa3;
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-10px);
    box-shadow:0 15px 40px rgba(255,79,163,0.35);
}

.card h3 {
    margin-bottom:15px;
    color: #ff007f;
    font-size: 18px;
    font-weight: 600;
}

.card p {
    font-size: 36px;
    font-weight: 700;
    color: #ff4fa3;
}

/* ================= TABLE ================= */
.table-box {
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow: 0 10px 30px rgba(255,79,163,0.15);
}

.table-box h3 {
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

.btn-pinjam {
    background: linear-gradient(135deg, #ff4fa3, #ff007f);
    color:white;
    padding:10px 25px;
    border-radius:25px;
    text-decoration:none;
    font-weight:600;
    display:inline-block;
    transition: all 0.3s ease;
    box-shadow: 0 4px 10px rgba(255,79,163,0.3);
}

.btn-pinjam:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(255,79,163,0.4);
}

.badge-stok {
    background: linear-gradient(135deg, #4ade80, #22c55e);
    color:white;
    padding:6px 16px;
    border-radius:20px;
    font-weight:600;
    font-size: 13px;
    display: inline-block;
    box-shadow: 0 4px 10px rgba(34,197,94,0.3);
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>📚 E-Librarya</h2>

    <a href="{{ url('/') }}">🏠 Home</a>
    <a href="{{ route('register') }}">📝 Register</a>
    <a href="{{ route('peminjaman.user') }}">📚 Riwayat Peminjaman</a>
    <a href="{{ route('pengembalian.index') }}">🔄 Riwayat Pengembalian</a>
    <a href="{{ route('ulasan.index') }}">⭐ Ulasan</a>
   

    <div class="logout">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">🚪 Logout</button>
        </form>
    </div>
</div>

<!-- CONTENT -->
<div class="content">
    <div class="topbar">
        Dashboard User
    </div>

    <div class="main">
        <h1>Selamat Datang👋</h1>

        <!-- CARD INFO -->
        <div class="cards">
            <div class="card">
                <h3>📥 Total Peminjaman</h3>
                <p>{{ $totalPeminjaman }}</p>
            </div>

            <div class="card">
                <h3>📤 Total Pengembalian</h3>
                <p>{{ $totalPengembalian }}</p>
            </div>

            <div class="card">
                <h3>📖 Buku Dipinjam</h3>
                <p>{{ $bukuDipinjam }}</p>
            </div>
        </div>

        <!-- BUKU YANG BISA DIPINJAM -->
        <div class="table-box">
            <h3>📚 Buku yang Bisa Dipinjam</h3>
            <table>
                <thead>
                    <tr>
                        <th>Cover</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Stok Tersedia</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(\App\Models\Buku::where('stok', '>', 0)->get() as $buku)
                    <tr>
                        <td>
                            @if($buku->cover)
                                @if(file_exists(public_path('cover_buku/' . $buku->cover)))
                                    <img src="{{ asset('cover_buku/' . $buku->cover) }}"
                                         alt="{{ $buku->judul }}"
                                         style="width:100px;height:140px;object-fit:cover;border-radius:12px;box-shadow:0 6px 15px rgba(0,0,0,0.2);transition:all 0.3s ease;cursor:pointer;"
                                         onmouseover="this.style.transform='scale(1.1)'"
                                         onmouseout="this.style.transform='scale(1)'">
                                @elseif(file_exists(storage_path('app/public/' . $buku->cover)))
                                    <img src="{{ asset('storage/' . $buku->cover) }}"
                                         alt="{{ $buku->judul }}"
                                         style="width:100px;height:140px;object-fit:cover;border-radius:12px;box-shadow:0 6px 15px rgba(0,0,0,0.2);transition:all 0.3s ease;cursor:pointer;"
                                         onmouseover="this.style.transform='scale(1.1)'"
                                         onmouseout="this.style.transform='scale(1)'">
                                @else
                                    <div style="width:100px;height:140px;background:linear-gradient(135deg,#ff4fa3,#ff007f);border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto;font-size:48px;box-shadow:0 6px 15px rgba(0,0,0,0.2);">
                                        📖
                                    </div>
                                @endif
                            @else
                                <div style="width:100px;height:140px;background:linear-gradient(135deg,#ff4fa3,#ff007f);border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto;font-size:48px;box-shadow:0 6px 15px rgba(0,0,0,0.2);">
                                    📖
                                </div>
                            @endif
                        </td>
                        <td style="font-weight:600;color:#333;">{{ $buku->judul }}</td>
                        <td>{{ $buku->penulis }}</td>
                        <td>{{ $buku->penerbit }}</td>
                        <td>
                            <span class="badge-stok">
                                {{ $buku->stok }} buku
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('peminjaman.create') }}" class="btn-pinjam">
                                📥 Pinjam
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:30px;color:#999;font-style:italic;">
                            Tidak ada buku yang tersedia saat ini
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
