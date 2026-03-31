<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Kategori</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
body { 
    font-family: 'Poppins', sans-serif; 
    background:#ffe6f0; 
    margin:0; 
    display:flex; 
    justify-content:center; 
    align-items:center; 
    height:100vh;
}
.form-container { 
    background:white; 
    padding:40px 50px; 
    border-radius:20px; 
    width:500px; 
    max-width:90%; 
    box-shadow:0 10px 30px rgba(0,0,0,0.15);
}
h2 { 
    text-align:center; 
    font-size:2.2rem; 
    margin-bottom:30px; 
    color:#ff3385;
}
input[type="text"] { 
    width:100%; 
    padding:15px; 
    border:1px solid #ddd; 
    border-radius:12px; 
    margin-top:8px; 
    font-size:1rem;
    transition:0.3s;
}
input[type="text"]:focus { 
    border-color:#ff66b2; 
    outline:none; 
}
button.save { 
    background:#ff66b2; 
    color:white; 
    padding:12px 30px; 
    border:none; 
    border-radius:15px; 
    cursor:pointer; 
    font-weight:600; 
    font-size:1rem; 
    margin-top:15px;
    transition:0.3s; 
}
button.save:hover { 
    background:#ff3385; 
}
.bg-pink-100 { 
    background:#ffe6f0; 
    color:#ff3385; 
    padding:12px; 
    margin-bottom:20px; 
    border-radius:12px; 
    text-align:center;
}
</style>
</head>
<body>

<div class="form-container">
    <h2>Edit Kategori</h2>

    @if(session('success'))
        <div class="bg-pink-100">{{ session('success') }}</div>
    @endif

    <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-5">
            <label for="nama" class="block font-semibold mb-2">Nama Kategori</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $kategori->nama) }}">
            @error('nama')
                <div class="text-red-500 mt-1">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="save">Update Kategori</button>
    </form>
</div>

</body>
</html>
