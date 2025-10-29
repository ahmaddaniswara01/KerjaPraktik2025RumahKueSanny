<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Exports\ReportExport;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    public function listKategori()
    {
        try {
            $kategori = Kategori::all();
            if ($kategori->isEmpty()) {
                return response()->json([
                    'id' => '0',
                    'message' => 'Kategori tidak ditemukan',
                    'data' => []
                ]);
            }
            return response()->json([
                'id' => '1',
                'message' => 'List Kategori',
                'data' => $kategori
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function addKategori(Request $request)
    {
        try {
            $kategoriValidate = $request->validate([
                'nama_kategori' => 'required|string|max:255',
            ]);

            Kategori::create($kategoriValidate);

            $kategori = Kategori::all();
            return response()->json([
                'id' => '1',
                'message' => 'Kategori berhasil ditambahkan',
                'data' => $kategori
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function updateKategori(Request $request, $id)
    {
        try {
            $kategori = Kategori::findOrFail($id);
            $kategori->update($request->all());

            return response()->json([
                'id' => '1',
                'message' => 'Kategori berhasil diperbarui',
                'data' => $kategori
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function deleteKategori($id)
    {
        try {
            $kategori = Kategori::findOrFail($id);
            $kategori->delete();

            return response()->json([
                'id' => '1',
                'message' => 'Kategori berhasil dihapus',
                'data' => []
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function listProduk()
    {
        try {
            $produk = Produk::with('kategori')->get();
            if ($produk->isEmpty()) {
                return response()->json([
                    'id' => '0',
                    'message' => 'Produk tidak ditemukan',
                    'data' => []
                ]);
            }
            return response()->json([
                'id' => '1',
                'message' => 'List Produk',
                'data' => $produk
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function addProduk(Request $request)
    {
        try {
            $request->validate([
                'nama_produk' => 'required|string|max:255',
                'harga_produk' => 'required|numeric',
                'deskripsi_produk' => 'nullable|string',
                'gambar_produk' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'status_produk' => 'required|boolean',
                'kategori_id' => 'required|exists:kategoris,id'
            ]);

            $path = null;
            if ($request->hasFile('gambar_produk')) {
                $path = $request->file('gambar_produk')->store('produk', 'public');
            }

            $produk = Produk::create([
                'nama_produk' => $request->nama_produk,
                'harga_produk' => $request->harga_produk,
                'deskripsi_produk' => $request->deskripsi_produk,
                'gambar_produk' => $path,
                'status_produk' => $request->status_produk,
                'kategori_id' => $request->kategori_id
            ]);

            return response()->json([
                'id' => '1',
                'message' => 'Produk berhasil ditambahkan',
                'data' => $produk->load('kategori')
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function updateProduk(Request $request, $id)
    {
        try {
            $request->validate([
                'nama_produk' => 'sometimes|required|string|max:255',
                'harga_produk' => 'sometimes|required|numeric',
                'deskripsi_produk' => 'nullable|string',
                'gambar_produk' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'status_produk' => 'sometimes|required|boolean',
                'kategori_id' => 'sometimes|required|exists:kategoris,id'
            ]);

            $produk = Produk::findOrFail($id);

            // Update gambar jika ada gambar baru di-upload
            if ($request->hasFile('gambar_produk')) {
                // Hapus gambar lama jika ada
                if ($produk->gambar_produk && Storage::disk('public')->exists($produk->gambar_produk)) {
                    Storage::disk('public')->delete($produk->gambar_produk);
                }

                // Simpan gambar baru
                $path = $request->file('gambar_produk')->store('produk', 'public');
                $produk->gambar_produk = $path;
            }

            // Update field lainnya
            $produk->fill($request->except('gambar_produk')); // agar gambar tidak tertimpa null
            $produk->save();

            return response()->json([
                'id' => '1',
                'message' => 'Produk berhasil diperbarui',
                'data' => $produk->fresh('kategori')
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }


    public function deleteProduk($id)
    {
        try {
            $produk = Produk::findOrFail($id);
            $produk->delete();

            return response()->json([
                'id' => '1',
                'message' => 'Produk berhasil dihapus',
                'data' => []
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }



    // public function export(Request $request)
    // {
    //     $year = $request->input('year');
    //     $month = $request->input('month');

    //     $query = CatatanProduct::with('product');

    //     if ($year && $month) {
    //         // Monthly
    //         $start = Carbon::createFromDate($year, $month, 1)->startOfMonth();
    //         $end = Carbon::createFromDate($year, $month, 1)->endOfMonth();
    //         $query->whereBetween('created_at', [$start, $end]);
    //     } elseif ($year && !$month) {
    //         // Yearly
    //         $start = Carbon::createFromDate($year, 1, 1)->startOfYear();
    //         $end = Carbon::createFromDate($year, 12, 31)->endOfYear();
    //         $query->whereBetween('created_at', [$start, $end]);
    //     }
    //     // else: no filter, all data

    //     $data = $query->get();

    //     return Excel::download(new ReportExport($data), 'laporan-transaksi.xlsx');
    // }
}
