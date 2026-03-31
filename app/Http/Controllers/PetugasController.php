<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    // Dashboard Petugas
    public function dashboard()
    {
        $totalBuku = Buku::count();
        $totalPeminjaman = Peminjaman::count();
        $totalPengembalian = Pengembalian::count();

        return view('dashboard.petugas', compact(
            'totalBuku',
            'totalPeminjaman',
            'totalPengembalian'
        ));
    }

    // Tampil semua petugas
    public function index()
    {
        $petugas = User::where('role', 'petugas')->get();
        return view('petugas.index', compact('petugas'));
    }

    // Form tambah petugas
    public function create()
    {
        return view('petugas.create');
    }

    // Simpan petugas baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'petugas'
        ]);

        return redirect()->route('petugas.index')
                         ->with('success', 'Petugas berhasil ditambahkan');
    }

    // Form edit petugas
    public function edit($id)
    {
        $petugas = User::where('role', 'petugas')->findOrFail($id);
        return view('petugas.edit', compact('petugas'));
    }

    // Update data petugas
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:6',
        ]);

        $petugas = User::findOrFail($id);
        $petugas->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password ? Hash::make($request->password) : $petugas->password
        ]);

        return redirect()->route('petugas.index')
                         ->with('success', 'Petugas berhasil diupdate');
    }

    // Hapus petugas
    public function destroy($id)
    {
        $petugas = User::where('role', 'petugas')->findOrFail($id);
        $petugas->delete();

        return redirect()->route('petugas.index')
                         ->with('success', 'Petugas berhasil dihapus');
    }
}