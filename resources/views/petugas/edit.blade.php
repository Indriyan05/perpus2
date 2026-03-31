<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Petugas</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    background:#ffe6f0;
    margin:0;
    padding:40px;
}

.container{
    background:white;
    padding:30px;
    border-radius:15px;
    max-width:500px;
    margin:auto;
    box-shadow:0 10px 25px rgba(255,102,178,0.2);
}

h2{
    text-align:center;
    color:#ff3385;
}

input{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
    border-radius:8px;
    border:1px solid #ccc;
}

button{
    width:100%;
    padding:12px;
    background:#ff3385;
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-weight:600;
}

button:hover{
    background:#ff1a75;
}
</style>
</head>
<body>

<div class="container">
    <h2>Edit Petugas</h2>

    <form action="{{ route('petugas.update', $petugas->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama</label>
        <input type="text" name="name" value="{{ $petugas->name }}" required>

        <label>Email</label>
        <input type="email" name="email" value="{{ $petugas->email }}" required>

        <button type="submit">Update</button>
    </form>
</div>

</body>
</html>
