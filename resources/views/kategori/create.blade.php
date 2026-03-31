<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Kategori</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #ffe6f0, #ffd1e8);
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* Card Form */
.form-card {
    background: white;
    border-radius: 25px;
    padding: 50px 60px;
    width: 500px;
    max-width: 95%;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.form-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.25);
}

/* Heading */
h1 {
    font-size: 2.5rem;
    color: #ff3385;
    font-weight: 700;
    margin-bottom: 30px;
}

/* Input Field */
.input-group {
    position: relative;
    margin-bottom: 20px;
}
.input-group svg {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #ff66b2;
}
input[type="text"] {
    width: 100%;
    padding: 15px 20px 15px 45px;
    border-radius: 15px;
    border: 1px solid #ddd;
    font-size: 1rem;
    transition: 0.3s, transform 0.3s;
}
input[type="text"]:focus {
    outline: none;
    border-color: #ff66b2;
    box-shadow: 0 0 10px rgba(255,102,178,0.3);
    transform: scale(1.02);
}

/* Button */
button.save {
    background: #ff66b2;
    color: white;
    font-weight: 600;
    font-size: 1.1rem;
    padding: 15px 40px;
    border-radius: 20px;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
}
button.save:hover {
    background: #ff3385;
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(255,51,133,0.3);
}

/* Success Message */
.bg-success {
    background: #ffe6f0;
    color: #ff3385;
    padding: 15px;
    border-radius: 15px;
    margin-bottom: 20px;
    font-weight: 600;
    text-align: center;
    box-shadow: 0 5px 15px rgba(255,51,133,0.2);
}

/* Error Message */
.text-red-500 {
    background: #ffe6f0;
    padding: 8px 12px;
    border-radius: 10px;
    display: inline-block;
    margin-bottom: 10px;
}
</style>
</head>
<body>

<div class="form-card">
    <h1>Tambah Kategori</h1>

    @if(session('success'))
        <div class="bg-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('kategori.store') }}" method="POST">
        @csrf
        <div class="input-group">
            <input type="text" name="nama" placeholder="Masukkan nama kategori" value="{{ old('nama') }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </div>
        @error('nama')
            <div class="text-red-500">{{ $message }}</div>
        @enderror
        <button type="submit" class="save">Tambah Kategori</button>
    </form>
</div>

</body>
</html>
