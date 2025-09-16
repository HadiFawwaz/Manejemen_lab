<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
{
    $query = Barang::query();

    // Filter search
    if ($request->has('search') && $request->search != '') {
        $query->where('nama_barang', 'like', '%'.$request->search.'%')
              ->orWhere('barang_lab', 'like', '%'.$request->search.'%');
    }

    // Pagination
    $barangs = $query->paginate(10)->withQueryString(); // <- penting biar query search tetap ada saat pindah halaman

    return view('barang.index', compact('barangs'));
}

    public function create()
    {
        $labs = [
            1 => 'Lab 1',
            2 => 'Lab 2',
            3 => 'Lab 3',
            4 => 'Lab 4',
            5 => 'Lab 5',
            6 => 'Lab 6',
        ];

        return view('barang.create', compact('labs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang'   => 'required|string|max:255',
            'barang_lab'    => 'required|integer',
            'gambar_barang' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status_barang' => 'required|in:tersedia,dipinjam,rusak',
        ]);

        if ($request->hasFile('gambar_barang')) {
            $validated['gambar_barang'] = $request->file('gambar_barang')->store('barang_images', 'public');
        }

        Barang::create($validated);

        return redirect()->route('dashboard')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        $labs = [
            1 => 'Lab 1',
            2 => 'Lab 2',
            3 => 'Lab 3',
            4 => 'Lab 4',
            5 => 'Lab 5',
            6 => 'Lab 6',
        ];

        return view('barang.edit', compact('barang', 'labs'));
    }

    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'nama_barang'   => 'required|string|max:255',
            'barang_lab'    => 'required|integer',
            'gambar_barang' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status_barang' => 'required|in:tersedia,dipinjam,rusak',
        ]);

        if ($request->hasFile('gambar_barang')) {
            $validated['gambar_barang'] = $request->file('gambar_barang')->store('barang_images', 'public');
        }

        $barang->update($validated);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus.');
    }
}
