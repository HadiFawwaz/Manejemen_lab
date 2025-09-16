<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
{
    $transaksis = Transaksi::with('barang')->latest()->get();
    return view('transaksi.index', compact('transaksis'));
}

   public function create()
{
    // Ambil hanya barang yang tersedia
    $barangs = Barang::where('status_barang', 'tersedia')->get();

    return view('transaksi.create', compact('barangs'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'barang_id'      => 'required|exists:barangs,id',
        'jumlah_pinjam'  => 'required|integer|min:1',
        'nama_peminjam'  => 'required|string|max:255',
        'tanggal_pinjam' => 'required|date',
        'tanggal_kembali'=> 'nullable|date',
    ]);

    // Tambah status default pending
    $validated['status_transaksi'] = 'pending';

    Transaksi::create($validated);

    return redirect()->route('welcome')->with('success', 'Form peminjaman berhasil dikirim.');
}

public function accept(Transaksi $transaksi)
{
    $transaksi->update(['status_transaksi' => 'accepted']);
    $transaksi->barang->update(['status_barang' => 'dipinjam']);
    return redirect()->route('transaksi.index')->with('success', 'Transaksi diterima.');
}

public function decline(Transaksi $transaksi)
{
    $transaksi->update(['status_transaksi' => 'declined']);
    return redirect()->route('transaksi.index')->with('success', 'Transaksi ditolak.');
}


}
