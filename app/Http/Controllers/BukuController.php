<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BukuController extends Controller
{
    // ===============================
    // INDEX (TAMPIL DATA BUKU)
    // ===============================
    public function index()
    {
        $buku = Buku::with('kategori')->get();
        return view('buku.index', compact('buku'));
    }

    // ===============================
    // FORM TAMBAH
    // ===============================
    public function create()
    {
        if(Auth::user()->role != 'admin'){
            abort(403);
        }

        $kategori = Kategori::all();
        return view('buku.create', compact('kategori'));
    }

    // ===============================
    // SIMPAN DATA
    // ===============================
    public function store(Request $request)
{
    $request->validate([
        'judul' => 'required|string|max:255',
        'penulis' => 'required|string|max:255',
        'penerbit' => 'required|string|max:255',
        'tahun' => 'required|integer',
        'stok' => 'required|integer',
        'kategori_id' => 'required|exists:kategoris,id',
        'cover' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
    ]);

    $data = $request->all();

    if($request->hasFile('cover')){
        $data['cover'] = $request->file('cover')->store('cover','public');
    }

    Buku::create($data);

    return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan!');
}
    // ===============================
    // FORM EDIT
    // ===============================
    public function edit(Buku $buku)
    {
        if(Auth::user()->role != 'admin'){
            abort(403);
        }

        $kategori = Kategori::all();
        return view('buku.edit', compact('buku','kategori'));
    }

    // ===============================
    // UPDATE
    // ===============================
    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun' => 'required|integer',
            'kategori_id' => 'required',
            'stok' => 'required|integer',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('cover')) {
            if($buku->cover && file_exists(public_path('cover_buku/'.$buku->cover))){
                unlink(public_path('cover_buku/'.$buku->cover));
            }
            $file = $request->file('cover');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('cover_buku'), $filename);
            $data['cover'] = $filename;
        }

        $buku->update($data);

        return redirect()->route('buku.index')
            ->with('success','Buku berhasil diupdate');
    }

    // ===============================
    // HAPUS
    // ===============================
    public function destroy(Buku $buku)
    {
        if(Auth::user()->role != 'admin'){
            abort(403);
        }

        if($buku->cover && file_exists(public_path('cover_buku/'.$buku->cover))){
            unlink(public_path('cover_buku/'.$buku->cover));
        }

        $buku->delete();

        return redirect()->route('buku.index')
            ->with('success','Buku berhasil dihapus');
    }
}