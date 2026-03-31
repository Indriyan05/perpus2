<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengembalian;
use App\Models\User;
use App\Models\Buku;

class PengembalianController extends Controller
{
    // Tampilkan semua data
    public function index() 
    {
        $pengembalian = Pengembalian::with('user', 'buku')->get();
        return view('pengembalian.index', compact('pengembalian'));
    }

    // Form tambah
    public function create()
    {
        $users = User::all();   // ambil semua user untuk dropdown
        $bukus = Buku::all();   // ambil semua buku untuk dropdown
        return view('pengembalian.create', compact('users', 'bukus'));
    }

    // Simpan data
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'buku_id' => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
            'tanggal_pengembalian' => 'nullable|date',
            'status' => 'required|string'
        ]);

        $pengembalian = Pengembalian::create($request->all());
        
        // Jika status sudah dikembalikan, tambah stok buku
        if ($request->status == 'sudah dikembalikan') {
            $buku = Buku::find($request->buku_id);
            $buku->increment('stok');
        }

        // Redirect ke halaman cetak bukti
        return redirect()->route('pengembalian.bukti', $pengembalian->id);
    }

    // ==============================
    // Cetak Bukti Pengembalian
    // ==============================
    public function bukti($id)
    {
        $pengembalian = Pengembalian::with('user', 'buku')->findOrFail($id);
        return view('pengembalian.bukti', compact('pengembalian'));
    }

    // Form edit
    public function edit(Pengembalian $pengembalian)
    {
        $users = User::all();   // ambil semua user untuk dropdown
        $bukus = Buku::all();   // ambil semua buku untuk dropdown
        return view('pengembalian.edit', compact('pengembalian', 'users', 'bukus'));
    }

    // Update data
    public function update(Request $request, Pengembalian $pengembalian)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'buku_id' => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
            'tanggal_pengembalian' => 'nullable|date',
            'status' => 'required|string'
        ]);

        // Cek jika status berubah dari belum dikembalikan ke sudah dikembalikan
        if ($pengembalian->status != 'sudah dikembalikan' && $request->status == 'sudah dikembalikan') {
            $buku = Buku::find($request->buku_id);
            $buku->increment('stok');
        }

        $pengembalian->update($request->all());

        return redirect()->route('pengembalian.index')
                         ->with('success', 'Data Pengembalian berhasil diupdate');
    }

    // Hapus data
    public function destroy(Pengembalian $pengembalian)
    {
        $pengembalian->delete();
        return redirect()->route('pengembalian.index')
                         ->with('success', 'Data Pengembalian berhasil dihapus');
    }
}