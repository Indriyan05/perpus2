<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ulasan;
use App\Models\User;
use App\Models\Buku;

class UlasanController extends Controller
{
    public function index()
    {
        $ulasans = Ulasan::with(['user','buku'])->get();
        return view('ulasan.index', compact('ulasans'));
    }

    public function create()
    {
        $users = User::all();
        $buku = Buku::all();
        return view('ulasan.create', compact('users','buku'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'buku_id' => 'required',
            // ✅ Rating bebas tanpa batas maksimal
            'rating' => 'required|integer',
            'komentar' => 'nullable|string'
        ]);

        Ulasan::create($request->all());

        return redirect()->route('ulasan.index')
                         ->with('success', 'Ulasan berhasil ditambahkan');
    }

    public function edit(Ulasan $ulasan)
    {
        $users = User::all();
        $buku = Buku::all();
        return view('ulasan.edit', compact('ulasan','users','buku'));
    }

    public function update(Request $request, Ulasan $ulasan)
    {
        $request->validate([
            'user_id' => 'required',
            'buku_id' => 'required',
            // ✅ Rating bebas tanpa batas maksimal
            'rating' => 'required|integer',
            'komentar' => 'nullable|string',
        ]);

        $ulasan->update($request->all());

        return redirect()->route('ulasan.index')
                         ->with('success', 'Ulasan berhasil diupdate');
    }

    public function destroy(Ulasan $ulasan)
    {
        $ulasan->delete();
        return redirect()->route('ulasan.index')
                         ->with('success', 'Ulasan berhasil dihapus');
    }
}