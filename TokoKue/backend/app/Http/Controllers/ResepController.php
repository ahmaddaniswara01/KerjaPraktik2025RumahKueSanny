<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resep;
use App\Models\BahanBaku;

class ResepController extends Controller
{
    public function listBahanBaku()
    {
        try {
            $bahanBaku = BahanBaku::all();
            if ($bahanBaku->isEmpty()) {
                return response()->json([
                    'id' => '0',
                    'message' => 'Bahan baku tidak ditemukan',
                    'data' => []
                ]);
            }
            return response()->json([
                'id' => '1',
                'message' => 'List Bahan Baku',
                'data' => $bahanBaku
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function addBahanBaku(Request $request)
    {
        try {
            $bahanBakuValidate = $request->validate([
                'nama_bahan' => 'required|string|max:255',
                'stok' => 'required|integer',
                'satuan' => 'required|string|max:50',
                'harga_bahan' => 'required|numeric',
            ]);

            BahanBaku::create($bahanBakuValidate);

            $bahanBaku = BahanBaku::all();
            return response()->json([
                'id' => '1',
                'message' => 'Bahan baku berhasil ditambahkan',
                'data' => $bahanBaku
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function updateBahanBaku(Request $request, $id)
    {
        try {
            $bahanBaku = BahanBaku::findOrFail($id);
            $bahanBaku->update($request->all());

            return response()->json([
                'id' => '1',
                'message' => 'Bahan baku berhasil diperbarui',
                'data' => $bahanBaku
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function deleteBahanBaku($id)
    {
        try {
            $bahanBaku = BahanBaku::findOrFail($id);
            $bahanBaku->delete();

            return response()->json([
                'id' => '1',
                'message' => 'Bahan baku berhasil dihapus',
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

    public function listResep()
    {
        try {
            $resep = Resep::with(['produk', 'bahanBaku'])->get();
            if ($resep->isEmpty()) {
                return response()->json([
                    'id' => '0',
                    'message' => 'Resep tidak ditemukan',
                    'data' => []
                ]);
            }
            return response()->json([
                'id' => '1',
                'message' => 'List Resep',
                'data' => $resep
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function addResep(Request $request)
    {
        try {
            $resepValidate = $request->validate([
                'product_id' => 'required|exists:produks,id',
                'bahan_baku_id' => 'required|exists:bahan_bakus,id',
                'takaran' => 'required|max:255',
                'jumlah_bijian' => 'required|numeric',
            ]);

            Resep::create($resepValidate);

            return response()->json([
                'id' => '1',
                'message' => 'Resep berhasil ditambahkan',
                'data' => $resepValidate
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function updateResep(Request $request, $id)
    {
        try {
            $resep = Resep::findOrFail($id);
            $resep->update($request->all());

            return response()->json([
                'id' => '1',
                'message' => 'Resep berhasil diperbarui',
                'data' => $resep
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function deleteResep($id)
    {
        try {
            $resep = Resep::findOrFail($id);
            $resep->delete();

            return response()->json([
                'id' => '1',
                'message' => 'Resep berhasil dihapus',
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
}
