<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Buku;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with('buku','user')->get();
        $pengembalians = Pengembalian::with('buku','user')->get();
        $bukus = Buku::all();

        return view('laporan.index', compact('peminjamans','pengembalians','bukus'));
    }

   public function pdf() {
    $peminjamans = Peminjaman::with('buku','user')->get();
    $pengembalians = Pengembalian::with(['user','buku'])->get();
    $bukus = Buku::all();

    $tanggal_cetak = now()->format('d-m-Y');

    $pdf = Pdf::loadView('laporan.pdf', compact('peminjamans', 'pengembalians', 'bukus', 'tanggal_cetak'));
    return $pdf->download('Laporan_E-Librarya_'.$tanggal_cetak.'.pdf');
}
}