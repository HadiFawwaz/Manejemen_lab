<?php

namespace App\Http\Controllers;

use App\Models\Barang;

class WelcomeController extends Controller
{
    public function index()
    {
        // Ambil barang tersedia yang belum dipinjam
        $barangs = Barang::where('status_barang', 'tersedia')
            ->whereDoesntHave('transaksis', function($query) {
                $query->where('status_transaksi', 'accepted');
            })
            ->get();

        return view('welcome', compact('barangs'));
    }
}
