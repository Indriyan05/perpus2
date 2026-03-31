<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard - Data Peminjaman</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    display: flex;
    min-height: 100vh;
    background: #fff0f5;
}

/* Sidebar */
.sidebar {
    width: 220px;
    background: #ff66b2;
    color: white;
    padding: 20px;
    display: flex;
    flex-direction: column;
}
.sidebar h2 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 30px;
}
.sidebar a {
    color: white;
    text-decoration: none;
    padding: 10px 15px;
    margin-bottom: 10px;
    border-radius: 10px;
    display: block;
    transition: 0.3s;
}
.sidebar a:hover {
    background: #ff3385;
}

/* Main content */
.main {
    flex: 1;
    padding: 20px 40px;
}

/* Header */
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #ff66b2;
    color: white;
    padding: 15px 25px;
    border-radius: 10px;
    margin-bottom: 20px;
}
header form button {
    background: #fff;
    color: #ff66b2;
    padding: 8px 16px;
    border-radius: 10px;
    border: none;
    cursor: pointer;
}

/* Card */
.card {
    background:#fff;
    padding:20px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(255,102,178,0.2);
}

/* Table */
.table-container {
    overflow-x:auto;
    margin-top:20px;
}
table {
    width:100%;
    border-collapse:collapse;
}
th, td {
    padding:12px 15px;
    text-align:left;
}
th {
    background:#ff66b2;
    color:#fff;
    border-radius:10px;
}
tr:nth-child(even) {
    background:#ffe6f0;
}
tr:hover {
    background:#ffd1e8;
}
.action-btn {
    background:#ff66b2;
    color:#fff;
    padding:6px 12px;
    border-radius:8px;
    font-size:0.85rem;
    cursor:pointer;
    transition:all 0.3s ease;
    border:none;
}
.action-btn:hover {
    background:#ff3385;
}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>Perpus</h2>
    <a href="#">Dashboard</a>
    <a href="#">Buku</a>
    <a href="#">Kategori</a>
    <a href="#">Data Peminjaman</a>
    <a href="#">Data Pengembalian</a>
    <a href="#">User</a>
</div>

<!-- Main content -->
<div class="main">
    <header>
        <div>Data Peminjaman</div>
        <form method="POST" action="#">
            <button type="submit">Logout</button>
        </form>
    </header>

    <div class="card">
        <h2>Daftar Buku yang Dipinjam</h2>
        <p>Berikut adalah data peminjaman Anda.</p>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Dasar Laravel</td>
                        <td>2026-02-15</td>
                        <td>2026-02-22</td>
                        <td>Sedang Dipinjam</td>
                        <td><button class="action-btn">Kembalikan</button></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>PHP OOP Lengkap</td>
                        <td>2026-02-10</td>
                        <td>2026-02-17</td>
                        <td>Selesai</td>
                        <td><button class="action-btn" disabled>Selesai</button></td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Tailwind CSS Modern</td>
                        <td>2026-02-12</td>
                        <td>2026-02-19</td>
                        <td>Sedang Dipinjam</td>
                        <td><button class="action-btn">Kembalikan</button></td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>JavaScript Dasar</td>
                        <td>2026-02-14</td>
                        <td>2026-02-21</td>
                        <td>Selesai</td>
                        <td><button class="action-btn" disabled>Selesai</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
