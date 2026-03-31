<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Buku</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
body { font-family:'Poppins'; background:#ffe6f0; margin:0; min-height:100vh; display:flex; justify-content:center; align-items:center;}
.wrapper { width:100%; display:flex; justify-content:center;}
.form-box { background:white; padding:30px; border-radius:16px; width:100%; max-width:500px; box-shadow:0 10px 25px rgba(0,0,0,0.1); text-align:left;}
input, select { width:100%; padding:10px; margin:8px 0; border-radius:8px; border:1px solid #ccc;}
.btn { width:100%; background:#ff4da6; color:white; border:none; padding:10px; border-radius:8px; cursor:pointer; margin-top:10px;}
.btn:hover { background:#e60073; }
.alert { background:#f8d7da; color:#721c24; padding:10px; border-radius:8px; margin-bottom:10px;}
.back { display:block; margin-bottom:10px; text-decoration:none; color:#ff3385; font-weight:600;}
.cover-preview { margin-top:5px; max-width:120px; border-radius:8px; }
</style>
</head>
<body>
<div class="wrapper">
    <div class="form-box">
        <h2>Edit Buku</h2>
        <a href="{{ route('buku.index') }}" class="back">← Kembali ke Data Buku</a>

        {{-- Error --}}
        @if ($errors->any())
            <div class="alert">
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <label>Judul Buku</label>
            <input type="text" name="judul" value="{{ old('judul',$buku->judul) }}" required>

            <label>Penulis</label>
            <input type="text" name="penulis" value="{{ old('penulis',$buku->penulis) }}" required>

            <label>Penerbit</label>
            <input type="text" name="penerbit" value="{{ old('penerbit',$buku->penerbit) }}" required>

           <label>Tahun Terbit</label>
           <input type="number" name="tahun" value="{{ old('tahun', $buku->tahun ?? '') }}" required>

            <label>Stok</label>
            <input type="number" name="stok" value="{{ old('stok',$buku->stok) }}" required>

            <label>Kategori</label>
            <select name="kategori_id" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategori as $k)
                    <option value="{{ $k->id }}" {{ old('kategori_id',$buku->kategori_id)==$k->id?'selected':'' }}>
                        {{ $k->nama }}
                    </option>
                @endforeach
            </select>

            <label>Cover Buku</label>
            <input type="file" name="cover">
            @if($buku->cover)
                <img src="{{ asset('cover_buku/'.$buku->cover) }}" class="cover-preview">
            @endif

            <button type="submit" class="btn">Update</button>
        </form>
    </div>
</div>
</body>
</html>