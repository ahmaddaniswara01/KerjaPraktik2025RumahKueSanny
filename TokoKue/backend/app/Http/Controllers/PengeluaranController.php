<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengeluaran;

class PengeluaranController extends Controller
{
    public function listPengeluaran()
    {
        try {
            $pengeluaran = Pengeluaran::all();
            if ($pengeluaran->isEmpty()) {
                return response()->json([
                    'id' => '0',
                    'message' => 'Pengeluaran tidak ditemukan',
                    'data' => []
                ]);
            }
            return response()->json([
                'id' => '1',
                'message' => 'List Pengeluaran',
                'data' => $pengeluaran
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function addPengeluaran(Request $request)
    {
        $request->validate([
            'jenis_pengeluaran' => 'required|string|max:255',
            'jumlah_pengeluaran' => 'required|numeric',
            'tanggal_pengeluaran' => 'required|date',
        ]);

        try {
            $pengeluaran = Pengeluaran::create($request->all());
            return response()->json([
                'id' => '1',
                'message' => 'Pengeluaran berhasil ditambahkan',
                'data' => $pengeluaran
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function updatePengeluaran(Request $request, $id)
    {
        $request->validate([
            'jenis_pengeluaran' => 'sometimes|required|string|max:255',
            'jumlah_pengeluaran' => 'sometimes|required|numeric',
            'tanggal_pengeluaran' => 'sometimes|required|date',
        ]);

        try {
            $pengeluaran = Pengeluaran::findOrFail($id);
            $pengeluaran->update($request->all());
            return response()->json([
                'id' => '1',
                'message' => 'Pengeluaran berhasil diperbarui',
                'data' => $pengeluaran
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function deletePengeluaran($id)
    {
        try {
            $pengeluaran = Pengeluaran::findOrFail($id);
            $pengeluaran->delete();
            return response()->json([
                'id' => '1',
                'message' => 'Pengeluaran berhasil dihapus',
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
