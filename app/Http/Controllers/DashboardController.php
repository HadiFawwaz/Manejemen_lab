<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $barangs = Barang::paginate(2);

        $tersedia = Barang::where('status_barang', 'tersedia')->count();
        $dipinjam = Barang::where('status_barang', 'dipinjam')->count();
        $rusak = Barang::where('status_barang', 'rusak')->count();

        return view('dashboard', compact('barangs', 'tersedia', 'dipinjam', 'rusak'));
    }
}
