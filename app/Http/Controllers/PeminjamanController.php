<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Buku;

class PeminjamanController extends Controller
{
    // ==============================
    // Tampilkan semua data
    // ==============================
    public function index()
    {
        // Jika user biasa, redirect ke halaman user
        if (auth()->user()->role == 'user') {
            return redirect()->route('peminjaman.user');
        }
        
        // Admin dan petugas bisa lihat semua
        $peminjamans = Peminjaman::with('user','buku')->get();
        
        return view('peminjaman.index', compact('peminjamans'));
    }

    // ==============================
    // Halaman khusus user
    // ==============================
    public function userIndex()
    {
        // Hanya tampilkan peminjaman milik user yang login
        $peminjamans = Peminjaman::with('user','buku')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('peminjaman.user_index', compact('peminjamans'));
    }

    // ==============================
    // Form tambah
    // ==============================
    public function create()
    {
        $users = User::all();
        $bukus = Buku::all();

        return view('peminjaman.create', compact('users', 'bukus'));
    }

    // ==============================
    // Simpan data
    // ==============================
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'buku_id' => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
        ]);

        // User biasa hanya bisa membuat peminjaman dengan status menunggu
        $status = 'menunggu';
        
        // Admin dan petugas bisa set status sesuai input
        if (auth()->user()->role == 'admin' || auth()->user()->role == 'petugas') {
            $status = $request->status ?? 'menunggu';
        }

        $peminjaman = Peminjaman::create([
            'user_id' => $request->user_id,
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => $status
        ]);

        // Redirect ke halaman cetak bukti
        return redirect()->route('peminjaman.bukti', $peminjaman->id);
    }

    // ==============================
    // Cetak Bukti Peminjaman
    // ==============================
    public function bukti($id)
    {
        $peminjaman = Peminjaman::with('user', 'buku')->findOrFail($id);
        return view('peminjaman.bukti', compact('peminjaman'));
    }

    // ==============================
    // Form edit
    // ==============================
    public function edit($id)
    {
        // Hanya admin dan petugas yang bisa edit
        if (auth()->user()->role == 'user') {
            abort(403, 'Anda tidak memiliki akses untuk mengedit peminjaman');
        }
        
        $peminjaman = Peminjaman::findOrFail($id);
        $users = User::all();
        $bukus = Buku::all();

        return view('peminjaman.edit', compact('peminjaman','users','bukus'));
    }

    // ==============================
    // Update data
    // ==============================
    public function update(Request $request, $id)
    {
        // Hanya admin dan petugas yang bisa update
        if (auth()->user()->role == 'user') {
            abort(403, 'Anda tidak memiliki akses untuk mengupdate peminjaman');
        }
        
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'buku_id' => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
            'status' => 'required|string'
        ]);

        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->update([
            'user_id' => $request->user_id,
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => $request->status
        ]);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil diupdate');
    }

    // ==============================
    // Admin setuju
    // ==============================
    public function setuju($id)
    {
        // Hanya admin dan petugas yang bisa menyetujui
        if (auth()->user()->role == 'user') {
            abort(403, 'Anda tidak memiliki akses untuk menyetujui peminjaman');
        }
        
        $peminjaman = Peminjaman::with('buku')->findOrFail($id);
        
        // Cek apakah stok buku masih tersedia
        if ($peminjaman->buku->stok <= 0) {
            return redirect()->back()->with('error', 'Stok buku tidak tersedia');
        }
        
        // Update status peminjaman
        $peminjaman->update([
            'status' => 'disetujui'
        ]);
        
        // Kurangi stok buku
        $peminjaman->buku->decrement('stok');

        return redirect()->back()->with('success', 'Peminjaman disetujui dan stok buku dikurangi');
    }

    // ==============================
    // Admin tolak
    // ==============================
    public function tolak($id)
    {
        // Hanya admin dan petugas yang bisa menolak
        if (auth()->user()->role == 'user') {
            abort(403, 'Anda tidak memiliki akses untuk menolak peminjaman');
        }
        
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update([
            'status' => 'ditolak'
        ]);

        return redirect()->back()->with('success', 'Peminjaman ditolak');
    }

    // ==============================
    // Hapus data
    // ==============================
    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        // User biasa hanya bisa hapus peminjaman miliknya sendiri yang masih menunggu
        if (auth()->user()->role == 'user') {
            if ($peminjaman->user_id != auth()->id()) {
                abort(403, 'Anda tidak memiliki akses untuk menghapus peminjaman ini');
            }
            if ($peminjaman->status != 'menunggu') {
                return redirect()->back()->with('error', 'Hanya peminjaman yang masih menunggu yang bisa dibatalkan');
            }
        }
        
        $peminjaman->delete();

        return redirect()->back()->with('success', 'Peminjaman berhasil dibatalkan');
    }
}