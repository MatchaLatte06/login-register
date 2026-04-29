<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Menampilkan halaman daftar supplier.
     */
    public function index()
    {
        // Mengambil semua data supplier, bisa pakai orderBy jika ingin urut
        $suppliers = Supplier::orderBy('created_at', 'desc')->get(); 
        
        // Sesuaikan 'admin.supplier.index' dengan lokasi folder view Abang
        return view('supplier.supplier', compact('suppliers')); 
    }

    /**
     * Menampilkan halaman form tambah supplier.
     */
    public function create()
    {
        return view('admin.supplier.create');
    }

    /**
     * Menyimpan data supplier baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi inputan dari form
        $request->validate([
            'name'    => 'required|string|max:255',
            'telp'    => 'required|string|max:20',
            'address' => 'required|string',
        ]);

        // Simpan ke database
        Supplier::create([
            'name'    => $request->name,
            'telp'    => $request->telp,
            'address' => $request->address,
        ]);

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('admin.supplier.index')
                         ->with('success', 'Data Supplier berhasil ditambahkan!');
    }

    /**
     * Menampilkan halaman form edit supplier.
     */
    public function edit($id)
    {
        // Cari data supplier berdasarkan ID
        $supplier = Supplier::findOrFail($id);

        return view('admin.supplier.edit', compact('supplier'));
    }

    /**
     * Memperbarui data supplier di database.
     */
    public function update(Request $request, $id)
    {
        // Validasi inputan dari form
        $request->validate([
            'name'    => 'required|string|max:255',
            'telp'    => 'required|string|max:20',
            'address' => 'required|string',
        ]);

        // Cari data dan update
        $supplier = Supplier::findOrFail($id);
        $supplier->update([
            'name'    => $request->name,
            'telp'    => $request->telp,
            'address' => $request->address,
        ]);

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('admin.supplier.index')
                         ->with('success', 'Data Supplier berhasil diperbarui!');
    }

    /**
     * Menghapus data supplier dari database.
     */
    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();

        return redirect()->route('admin.supplier.index')
                         ->with('success', 'Data Supplier berhasil dihapus!');
    }
}