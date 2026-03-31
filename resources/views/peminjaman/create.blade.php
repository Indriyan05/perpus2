<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Peminjaman • E-Librarya</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #ffe6f0, #ffd1e8);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px 20px;
}

.form-container {
    width: 100%;
    max-width: 600px;
}

.form-card {
    background: white;
    border-radius: 25px;
    padding: 45px;
    box-shadow: 0 15px 40px rgba(255, 79, 163, 0.2);
    border: 2px solid #ffe6f0;
    animation: slideUp 0.5s ease-out;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.page-title {
    text-align: center;
    margin-bottom: 15px;
}

.page-title h2 {
    font-size: 32px;
    font-weight: 700;
    background: linear-gradient(135deg, #ff3385, #ff007f);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    display: inline-block;
}

.page-title .icon {
    font-size: 50px;
    margin-bottom: 10px;
    display: block;
}

.back-link {
    display: inline-block;
    color: #ff3385;
    text-decoration: none;
    font-weight: 600;
    margin-bottom: 25px;
    padding: 8px 15px;
    border-radius: 10px;
    transition: all 0.3s ease;
}

.back-link:hover {
    background: #fff0f6;
    transform: translateX(-5px);
}

.form-group {
    margin-bottom: 22px;
}

.form-group label {
    display: block;
    font-weight: 600;
    color: #333;
    margin-bottom: 10px;
    font-size: 14px;
    padding-left: 5px;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 14px 18px;
    border-radius: 15px;
    border: 2px solid #ffe0f0;
    outline: none;
    font-size: 14px;
    font-family: 'Poppins', sans-serif;
    background: #fafafa;
    transition: all 0.3s ease;
}

.form-group input:focus,
.form-group select:focus {
    border-color: #ff3385;
    background: white;
    box-shadow: 0 0 0 4px rgba(255, 51, 133, 0.1);
    transform: translateY(-2px);
}

.form-group input:disabled {
    background: #f5f5f5;
    color: #999;
    cursor: not-allowed;
}

.form-group select {
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23ff3385' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 15px center;
    padding-right: 40px;
}

.btn-submit {
    width: 100%;
    padding: 16px;
    border-radius: 15px;
    border: none;
    background: linear-gradient(135deg, #ff4fa3, #ff007f);
    color: white;
    font-weight: 700;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 15px;
    box-shadow: 0 8px 20px rgba(255, 79, 163, 0.4);
    position: relative;
    overflow: hidden;
}

.btn-submit::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s ease;
}

.btn-submit:hover::before {
    left: 100%;
}

.btn-submit:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(255, 79, 163, 0.5);
}

.alert {
    background: linear-gradient(135deg, #fee2e2, #fecaca);
    border-left: 4px solid #ef4444;
    padding: 15px 20px;
    border-radius: 12px;
    margin-bottom: 25px;
    color: #991b1b;
    box-shadow: 0 4px 10px rgba(239, 68, 68, 0.15);
}

.alert ul {
    margin: 0;
    padding-left: 20px;
}

.alert li {
    margin: 5px 0;
}
</style>
</head>
<body>

<div class="form-container">
    <div class="form-card">
        <div class="page-title">
            <span class="icon">📥</span>
            <h2>Tambah Peminjaman</h2>
        </div>

        <a href="{{ auth()->user()->role == 'user' ? route('peminjaman.user') : route('peminjaman.index') }}" class="back-link">← Kembali ke Data Peminjaman</a>

        @if ($errors->any())
            <div class="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('peminjaman.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>👤 Nama User</label>
                <select name="user_id" required>
                    <option value="">-- Pilih User --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>📚 Judul Buku</label>
                <select name="buku_id" required>
                    <option value="">-- Pilih Buku --</option>
                    @foreach($bukus as $buku)
                        <option value="{{ $buku->id }}">{{ $buku->judul }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>📅 Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" required>
            </div>

            <div class="form-group">
                <label>📅 Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" required>
            </div>

            <div class="form-group">
                <label>📊 Status</label>
                @if(auth()->user()->role == 'admin' || auth()->user()->role == 'petugas')
                    <select name="status" required>
                        <option value="menunggu">⏳ Menunggu</option>
                        <option value="disetujui">✅ Disetujui</option>
                        <option value="ditolak">❌ Ditolak</option>
                    </select>
                @else
                    <input type="text" value="⏳ Menunggu Persetujuan" disabled style="background: #f5f5f5; color: #666; cursor: not-allowed;">
                    <input type="hidden" name="status" value="menunggu">
                @endif
            </div>

            <button type="submit" class="btn-submit">💾 Simpan Peminjaman</button>
        </form>
    </div>
</div>

</body>
</html>