<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aset;
use App\Models\Karyawan;

class AssetController extends Controller
{
    public function listAset()
    {
        try {
            $aset = Aset::all();
            if ($aset->isEmpty()) {
                return response()->json([
                    'id' => '0',
                    'message' => 'Aset tidak ditemukan',
                    'data' => []
                ]);
            }
            return response()->json([
                'id' => '1',
                'message' => 'List Aset',
                'data' => $aset
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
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


    public function addAset(Request $request)
    {
        $request->validate([
            'nama_aset' => 'required|string|max:255',
            'nilai_aset' => 'required|numeric',
            'tanggal_perolehan' => 'required|date',
        ]);

        try {
            $aset = Aset::create($request->all());
            return response()->json([
                'id' => '1',
                'message' => 'Aset berhasil ditambahkan',
                'data' => $aset
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function updateAset(Request $request, $id)
    {
        $request->validate([
            'nama_aset' => 'required|string|max:255',
            'nilai_aset' => 'required|numeric',
            'tanggal_perolehan' => 'required|date',
        ]);

        try {
            $aset = Aset::findOrFail($id);
            $aset->update($request->all());
            return response()->json([
                'id' => '1',
                'message' => 'Aset berhasil diperbarui',
                'data' => $aset
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function deleteAset($id)
    {
        try {
            $aset = Aset::findOrFail($id);
            $aset->delete();
            return response()->json([
                'id' => '1',
                'message' => 'Aset berhasil dihapus',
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

    public function listKaryawan()
    {
        try {
            $karyawan = Karyawan::all();
            if ($karyawan->isEmpty()) {
                return response()->json([
                    'id' => '0',
                    'message' => 'Karyawan tidak ditemukan',
                    'data' => []
                ]);
            }
            return response()->json([
                'id' => '1',
                'message' => 'List Karyawan',
                'data' => $karyawan
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function addKaryawan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:15',
            'gaji' => 'required|numeric',
        ]);

        try {
            $karyawan = Karyawan::create($request->all());
            return response()->json([
                'id' => '1',
                'message' => 'Karyawan berhasil ditambahkan',
                'data' => $karyawan
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function updateKaryawan(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:15',
            'gaji' => 'required|numeric',
        ]);

        try {
            $karyawan = Karyawan::findOrFail($id);
            $karyawan->update($request->all());
            return response()->json([
                'id' => '1',
                'message' => 'Karyawan berhasil diperbarui',
                'data' => $karyawan
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function deleteKaryawan($id)
    {
        try {
            $karyawan = Karyawan::findOrFail($id);
            $karyawan->delete();
            return response()->json([
                'id' => '1',
                'message' => 'Karyawan berhasil dihapus',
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
