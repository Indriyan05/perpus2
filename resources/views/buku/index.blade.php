<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Buku</title>
<script src="https://cdn.tailwindcss.com"></script>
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

.main { 
    margin-left:280px; 
    width:100%; 
    padding:30px 40px; 
}

.main h2 {
    color: #ff3385;
    font-size: 32px;
    margin-bottom: 30px;
    text-shadow: 2px 2px 4px rgba(255,51,133,0.15);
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

.cover {
    max-height: 80px;
    width: auto;
    border-radius: 10px;
    display: block;
    margin: 0 auto;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    transition: transform 0.3s ease;
}

.cover:hover {
    transform: scale(1.1);
}

.btn-edit {
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
    color: white;
    padding: 8px 20px;
    border-radius: 20px;
    text-decoration: none;
    display: inline-block;
    font-weight: 600;
    font-size: 13px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 10px rgba(245,158,11,0.3);
    margin-right: 5px;
}

.btn-edit:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(245,158,11,0.4);
}

.btn-hapus {
    background: linear-gradient(135deg, #f87171, #ef4444);
    color: white;
    padding: 8px 20px;
    border-radius: 20px;
    border: none;
    font-weight: 600;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 10px rgba(239,68,68,0.3);
}

.btn-hapus:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(239,68,68,0.4);
}

.badge-stok {
    background: linear-gradient(135deg, #4ade80, #22c55e);
    color: white;
    padding: 6px 16px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 14px;
    display: inline-block;
    box-shadow: 0 4px 10px rgba(34,197,94,0.3);
}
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
    <h2>📚 Data Buku</h2>

    <a href="{{ route('buku.create') }}" class="btn-tambah">+ Tambah Buku</a>

    @if(session('success'))
        <div class="alert-success">✅ {{ session('success') }}</div>
    @endif

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Cover</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($buku as $b)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if($b->cover)
                            <img src="{{ asset('cover_buku/'.$b->cover) }}" alt="Cover" class="cover">
                        @else
                            <div style="width:60px;height:80px;background:linear-gradient(135deg,#ff66b2,#ff3385);border-radius:10px;display:flex;align-items:center;justify-content:center;margin:0 auto;font-size:24px;">
                                📖
                            </div>
                        @endif
                    </td>
                    <td style="font-weight:600;color:#333;">{{ $b->judul }}</td>
                    <td>{{ $b->penulis }}</td>
                    <td>{{ $b->kategori->nama ?? '-' }}</td>
                    <td>{{ $b->tahun }}</td>
                    <td><span class="badge-stok">{{ $b->stok }}</span></td>
                    <td>
                        <a href="{{ route('buku.edit',$b->id) }}" class="btn-edit">Edit</a>
                        <form action="{{ route('buku.destroy',$b->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn-hapus" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;padding:30px;color:#999;font-style:italic;">
                        Tidak ada data buku
                    </td>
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