<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Pengembalian • E-Librarya</title>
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
}

/* ================= SIDEBAR ================= */
.sidebar {
    width: 260px;
    background: linear-gradient(180deg, #ff4fa3, #ff007f);
    min-height: 100vh;
    padding: 25px 20px;
    color: white;
    position: fixed;
    box-shadow: 5px 0 25px rgba(0, 0, 0, 0.15);
}

.sidebar h2 {
    text-align: center;
    margin-bottom: 35px;
    font-size: 24px;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
    letter-spacing: 0.5px;
}

.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 14px 18px;
    margin-bottom: 10px;
    border-radius: 12px;
    transition: all 0.3s ease;
    font-size: 14px;
    font-weight: 500;
}

.sidebar a:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: translateX(8px);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

/* ================= CONTENT ================= */
.content {
    flex: 1;
    margin-left: 280px;
    padding: 40px;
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

/* ================= FORM BOX ================= */
.form-container {
    max-width: 700px;
    margin: 0 auto;
}

.form-box {
    background: white;
    padding: 40px;
    border-radius: 25px;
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

.form-group {
    margin-bottom: 25px;
}

.form-group label {
    display: block;
    font-weight: 600;
    color: #333;
    margin-bottom: 10px;
    font-size: 14px;
    padding-left: 5px;
}

.form-group label::before {
    content: '📝 ';
    margin-right: 5px;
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

.form-group select {
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23ff3385' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 15px center;
    padding-right: 40px;
}

/* ================= BUTTONS ================= */
.form-actions {
    display: flex;
    gap: 15px;
    margin-top: 35px;
}

.btn {
    flex: 1;
    padding: 14px 30px;
    border-radius: 15px;
    border: none;
    font-weight: 700;
    font-size: 15px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-family: 'Poppins', sans-serif;
    position: relative;
    overflow: hidden;
}

.btn-primary {
    background: linear-gradient(135deg, #ff4fa3, #ff007f);
    color: white;
    box-shadow: 0 8px 20px rgba(255, 79, 163, 0.4);
}

.btn-primary::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s ease;
}

.btn-primary:hover::before {
    left: 100%;
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(255, 79, 163, 0.5);
}

.btn-secondary {
    background: white;
    color: #ff3385;
    border: 2px solid #ff3385;
    box-shadow: 0 4px 10px rgba(255, 79, 163, 0.2);
}

.btn-secondary:hover {
    background: #fff0f6;
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(255, 79, 163, 0.3);
}

/* ================= INFO BOX ================= */
.info-box {
    background: linear-gradient(135deg, #e0f2fe, #bae6fd);
    border-left: 4px solid #0ea5e9;
    padding: 15px 20px;
    border-radius: 12px;
    margin-bottom: 25px;
    font-size: 13px;
    color: #0c4a6e;
    box-shadow: 0 4px 10px rgba(14, 165, 233, 0.15);
}

.info-box::before {
    content: 'ℹ️ ';
    margin-right: 8px;
    font-size: 16px;
}

/* ================= ALERT ================= */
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

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>📚 E-Librarya</h2>
    <a href="{{ route('pengembalian.index') }}">📤 Data Pengembalian</a>
</div>

<!-- CONTENT -->
<div class="content">
    <div class="page-header">
        <span style="font-size: 40px;">✏️</span>
        <h2>Edit Pengembalian</h2>
    </div>

    <div class="form-container">
        <div class="form-box">
            <div class="info-box">
                Edit data pengembalian buku. Pastikan semua informasi sudah benar sebelum menyimpan perubahan.
            </div>

            @if ($errors->any())
                <div class="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('pengembalian.update', $pengembalian->id) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nama User</label>
                    <select name="user_id" required>
                        <option value="">-- Pilih User --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ $pengembalian->user_id == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Judul Buku</label>
                    <select name="buku_id" required>
                        <option value="">-- Pilih Buku --</option>
                        @foreach($bukus as $buku)
                            <option value="{{ $buku->id }}" {{ $pengembalian->buku_id == $buku->id ? 'selected' : '' }}>
                                {{ $buku->judul }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', $pengembalian->tanggal_pinjam) }}" required>
                </div>

                <div class="form-group">
                    <label>Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali', $pengembalian->tanggal_kembali) }}" required>
                </div>

                <div class="form-group">
                    <label>Tanggal Pengembalian</label>
                    <input type="date" name="tanggal_pengembalian" value="{{ old('tanggal_pengembalian', $pengembalian->tanggal_pengembalian) }}">
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="belum dikembalikan" {{ $pengembalian->status == 'belum dikembalikan' ? 'selected' : '' }}>⏳ Belum Dikembalikan</option>
                        <option value="sudah dikembalikan" {{ $pengembalian->status == 'sudah dikembalikan' ? 'selected' : '' }}>✅ Sudah Dikembalikan</option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        💾 Update Data
                    </button>
                    <a href="{{ route('pengembalian.index') }}" class="btn btn-secondary" style="text-decoration: none; text-align: center; line-height: 1.5;">
                        ↩️ Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>