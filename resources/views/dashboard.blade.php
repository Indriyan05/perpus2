<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <h1 class="text-3xl font-bold mb-6">
                Dashboard {{ ucfirst(auth()->user()->role) }}
            </h1>

            {{-- ADMIN --}}
            @if(auth()->user()->role == 'admin')
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <a href="#" class="bg-blue-500 text-white p-6 rounded-xl shadow hover:bg-blue-600">
                    📚 Data Buku
                </a>

                <a href="#" class="bg-green-500 text-white p-6 rounded-xl shadow hover:bg-green-600">
                    👥 Data User
                </a>

                <a href="#" class="bg-purple-500 text-white p-6 rounded-xl shadow hover:bg-purple-600">
                    🗂 Data Kategori
                </a>

                <a href="#" class="bg-yellow-500 text-white p-6 rounded-xl shadow hover:bg-yellow-600">
                    📦 Data Peminjaman
                </a>

                <a href="#" class="bg-red-500 text-white p-6 rounded-xl shadow hover:bg-red-600">
                    🔄 Data Pengembalian
                </a>

                <a href="#" class="bg-gray-700 text-white p-6 rounded-xl shadow hover:bg-gray-800">
                    📊 Laporan
                </a>

            </div>
            @endif


            {{-- PETUGAS --}}
            @if(auth()->user()->role == 'petugas')
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <a href="#" class="bg-blue-500 text-white p-6 rounded-xl shadow hover:bg-blue-600">
                    📚 Data Buku
                </a>

                <a href="#" class="bg-yellow-500 text-white p-6 rounded-xl shadow hover:bg-yellow-600">
                    📦 Peminjaman
                </a>

                <a href="#" class="bg-red-500 text-white p-6 rounded-xl shadow hover:bg-red-600">
                    🔄 Pengembalian
                </a>

            </div>
            @endif


            {{-- USER --}}
            @if(auth()->user()->role == 'user')
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <a href="#" class="bg-blue-500 text-white p-6 rounded-xl shadow hover:bg-blue-600">
                    📚 Lihat Buku
                </a>

                <a href="#" class="bg-yellow-500 text-white p-6 rounded-xl shadow hover:bg-yellow-600">
                    📦 Peminjaman Saya
                </a>

                <a href="#" class="bg-purple-500 text-white p-6 rounded-xl shadow hover:bg-purple-600">
                    ⭐ Ulasan
                </a>

            </div>
            @endif

        </div>
    </div>
</x-app-layout>
