<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Bukti Peminjaman</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #ff7eb3, #ffd1e8);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}
.bukti-card {
    background: white;
    max-width: 600px;
    width: 100%;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
}
.header {
    text-align: center;
    border-bottom: 3px solid #ff3385;
    padding-bottom: 20px;
    margin-bottom: 30px;
}
.header h1 {
    font-size: 28px;
    font-weight: 700;
    color: #ff3385;
    margin-bottom: 5px;
}
.header p {
    color: #666;
    font-size: 14px;
}
.info-row {
    display: flex;
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f0;
}
.info-label {
    font-weight: 600;
    width: 180px;
    color: #333;
}
.info-value {
    flex: 1;
    color: #666;
}
.status-badge {
    display: inline-block;
    padding: 8px 20px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 14px;
}
.status-menunggu {
    background: #fef3c7;
    color: #92400e;
}
.status-disetujui {
    background: #d1fae5;
    color: #065f46;
}
.status-ditolak {
    background: #fee2e2;
    color: #991b1b;
}
.footer {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 2px dashed #ddd;
    text-align: center;
}
.btn-group {
    display: flex;
    gap: 10px;
    justify-content: center;
    margin-top: 20px;
}
.btn {
    padding: 12px 30px;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
    text-decoration: none;
    display: inline-block;
}
.btn-print {
    background: #ff3385;
    color: white;
    border: none;
}
.btn-print:hover {
    background: #e02970;
    transform: translateY(-2px);
}
.btn-back {
    background: #e5e7eb;
    color: #374151;
}
.btn-back:hover {
    background: #d1d5db;
}
@media print {
    body {
        background: white;
    }
    .btn-group {
        display: none;
    }
    .bukti-card {
        box-shadow: none;
    }
}
</style>
</head>
<body>

<div class="bukti-card">
    <div class="header">
        <h1>📚 BUKTI PEMINJAMAN BUKU</h1>
        <p>E-Librarya - Sistem Perpustakaan Digital</p>
    </div>

    <div class="info-row">
        <div class="info-label">No. Peminjaman</div>
        <div class="info-value">#{{ str_pad($peminjaman->id, 5, '0', STR_PAD_LEFT) }}</div>
    </div>

    <div class="info-row">
        <div class="info-label">Nama Peminjam</div>
        <div class="info-value">{{ $peminjaman->user->name }}</div>
    </div>

    <div class="info-row">
        <div class="info-label">Email</div>
        <div class="info-value">{{ $peminjaman->user->email }}</div>
    </div>

    <div class="info-row">
        <div class="info-label">Judul Buku</div>
        <div class="info-value">{{ $peminjaman->buku->judul }}</div>
    </div>

    <div class="info-row">
        <div class="info-label">Penulis</div>
        <div class="info-value">{{ $peminjaman->buku->penulis }}</div>
    </div>

    <div class="info-row">
        <div class="info-label">Tanggal Pinjam</div>
        <div class="info-value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d F Y') }}</div>
    </div>

    <div class="info-row">
        <div class="info-label">Tanggal Kembali</div>
        <div class="info-value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d F Y') }}</div>
    </div>

    <div class="info-row">
        <div class="info-label">Status</div>
        <div class="info-value">
            @if($peminjaman->status == 'menunggu')
                <span class="status-badge status-menunggu">⏳ Menunggu Persetujuan</span>
            @elseif($peminjaman->status == 'disetujui')
                <span class="status-badge status-disetujui">✅ Disetujui</span>
            @else
                <span class="status-badge status-ditolak">❌ Ditolak</span>
            @endif
        </div>
    </div>

    <div class="footer">
        <p style="font-size: 13px; color: #999; margin-bottom: 5px;">
            Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d F Y, H:i') }} WIB
        </p>
        <p style="font-size: 12px; color: #999; font-style: italic;">
            Bukti ini adalah bukti sah peminjaman buku. Harap simpan dengan baik.
        </p>
    </div>

    <div class="btn-group">
        <button onclick="window.print()" class="btn btn-print">🖨️ Cetak Bukti</button>
        <a href="{{ auth()->user()->role == 'user' ? route('peminjaman.user') : route('peminjaman.index') }}" class="btn btn-back">← Kembali</a>
    </div>
</div>

</body>
</html>
