<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Ulasan</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-pink-100 font-poppins">

<div class="max-w-md mx-auto mt-10 bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-4 text-center">Edit Ulasan</h2>

    @if($errors->any())
        <div class="bg-red-200 p-2 mb-4 rounded">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('ulasan.update', $ulasan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>User</label>
        <select name="user_id" required class="w-full p-2 mb-3 border rounded">
            @foreach($users as $user)
                <option value="{{ $user->id }}"
                    {{ $ulasan->user_id == $user->id ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>

        <label>Buku</label>
        <select name="buku_id" required class="w-full p-2 mb-3 border rounded">
            @foreach($buku as $b)
                <option value="{{ $b->id }}"
                    {{ $ulasan->buku_id == $b->id ? 'selected' : '' }}>
                    {{ $b->judul }}
                </option>
            @endforeach
        </select>

        <!-- ⭐ Rating Sepuasnya -->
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

        <input type="hidden" name="rating" id="ratingInput"
               value="{{ $ulasan->rating }}" required>

        <label>Komentar</label>
        <textarea name="komentar"
                  class="w-full p-2 mb-3 border rounded"
                  placeholder="Tulis komentar...">{{ $ulasan->komentar }}</textarea>

        <button type="submit"
                class="w-full bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded transition">
            Update
        </button>
    </form>
</div>

<script>
let rating = {{ $ulasan->rating ?? 0 }};
const starContainer = document.getElementById('starContainer');
const ratingInput = document.getElementById('ratingInput');

function renderStars() {
    starContainer.textContent = "";
    for (let i = 0; i < rating; i++) {
        starContainer.textContent += "⭐";
    }
}

renderStars();

document.getElementById('addStar').addEventListener('click', function() {
    rating++;
    ratingInput.value = rating;
    renderStars();
});

document.getElementById('resetStar').addEventListener('click', function() {
    rating = 0;
    ratingInput.value = "";
    renderStars();
});
</script>

</body>
</html>