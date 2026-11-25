<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // Menampilkan semua barang
    public function index()
    {
        return response()->json(Barang::all());
    }

    // Menambahkan barang
    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal' => 'nullable|date',
            'kode_pengadaan' => 'nullable|string|max:30',
            'nama_barang' => 'nullable|string|max:100',
            'kode_barang' => 'required|string|max:30|unique:tb_barang,kode_barang',
            'merk' => 'nullable|string|max:50',
            'bahan' => 'nullable|string|max:100',
            'asal' => 'nullable|string|max:100',
            'banyak_barang' => 'nullable|integer',
            'harga_satuan' => 'nullable|numeric',
            'nilai_kontrak' => 'nullable|numeric'
        ]);

        $barang = Barang::create($data);

        return response()->json([
            'message' => 'Barang berhasil ditambahkan',
            'data' => $barang
        ], 201);
    }

    // Menampilkan barang berdasarkan kode
    public function show($id)
    {
        $barang = Barang::findOrFail($id);

        return response()->json($barang);
    }

    // Mengubah barang
    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $data = $request->validate([
            'tanggal' => 'sometimes|nullable|date',
            'kode_pengadaan' => 'sometimes|nullable|string|max:30',
            'nama_barang' => 'sometimes|nullable|string|max:100',
            'merk' => 'sometimes|nullable|string|max:50',
            'bahan' => 'sometimes|nullable|string|max:100',
            'asal' => 'sometimes|nullable|string|max:100',
            'banyak_barang' => 'sometimes|nullable|integer',
            'harga_satuan' => 'sometimes|nullable|numeric',
            'nilai_kontrak' => 'sometimes|nullable|numeric'
        ]);

        $barang->update($data);

        return response()->json([
            'message' => 'Barang berhasil diperbarui',
            'data' => $barang
        ]);
    }

    // Menghapus barang
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return response()->json([
            'message' => 'Barang berhasil dihapus'
        ]);
    }
}
