<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Ulasan</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-pink-100 font-poppins">

<div class="max-w-md mx-auto mt-10 bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-4 text-center">Tambah Ulasan</h2>

    @if($errors->any())
        <div class="bg-red-200 p-2 mb-4 rounded">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('ulasan.store') }}" method="POST">
        @csrf

        <label>User</label>
        <select name="user_id" required class="w-full p-2 mb-3 border rounded">
            <option value="">-- Pilih User --</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>

        <label>Buku</label>
        <select name="buku_id" required class="w-full p-2 mb-3 border rounded">
            <option value="">-- Pilih Buku --</option>
            @foreach($buku as $b)
                <option value="{{ $b->id }}">{{ $b->judul }}</option>
            @endforeach
        </select>

        <!-- ⭐ Rating Bebas -->
        <label class="block mb-2">Rating (Sepuasnya)</label>

        <div class="flex items-center space-x-3 mb-3">
            <button type="button" id="addStar"
                class="bg-pink-400 hover:bg-pink-500 text-white px-3 py-1 rounded">
                + Tambah Bintang
            </button>

            <button type="button" id="resetStar"
                class="bg-gray-400 hover:bg-gray-500 text-white px-3 py-1 rounded">
                Reset
            </button>
        </div>

        <div id="starContainer" class="text-2xl mb-2 break-words"></div>

        <input type="hidden" name="rating" id="ratingInput" required>

        <label>Komentar</label>
        <textarea name="komentar"
                  class="w-full p-2 mb-3 border rounded"
                  placeholder="Tulis komentar..."></textarea>

        <button type="submit"
                class="w-full bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded transition">
            Simpan
        </button>
    </form>
</div>

<script>
let rating = 0;
const starContainer = document.getElementById('starContainer');
const ratingInput = document.getElementById('ratingInput');

document.getElementById('addStar').addEventListener('click', function() {
    rating++;
    starContainer.textContent += "⭐";
    ratingInput.value = rating;
});

document.getElementById('resetStar').addEventListener('click', function() {
    rating = 0;
    starContainer.textContent = "";
    ratingInput.value = "";
});
</script>

</body>
</html>