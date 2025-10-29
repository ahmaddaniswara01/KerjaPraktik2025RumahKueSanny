<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TargetPenjualan;
use App\Models\Penjualan;
use App\Models\Invoice;

class PenjualanController extends Controller
{
    public function listTargetPenjualan()
    {
        try {
            $targetPenjualan = TargetPenjualan::with(['product'])->get();
            if ($targetPenjualan->isEmpty()) {
                return response()->json([
                    'id' => '0',
                    'message' => 'Target penjualan tidak ditemukan',
                    'data' => []
                ]);
            }
            return response()->json([
                'id' => '1',
                'message' => 'List Target Penjualan',
                'data' => $targetPenjualan
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function addTargetPenjualan(Request $request)
    {
        $request->validate([
            'bulan_tahun' => 'required|string|max:255',
            'jumlah_target' => 'required|numeric',
            'product_id' => 'required|exists:produks,id',
        ]);

        try {
            $targetPenjualan = TargetPenjualan::create($request->all());
            return response()->json([
                'id' => '1',
                'message' => 'Target penjualan berhasil ditambahkan',
                'data' => $targetPenjualan
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function updateTargetPenjualan(Request $request, $id)
    {
        $request->validate([
            'bulan_tahun' => 'sometimes|required|string|max:255',
            'jumlah_target' => 'sometimes|required|numeric',
            'product_id' => 'sometimes|required|exists:produks,id',
        ]);

        try {
            $targetPenjualan = TargetPenjualan::findOrFail($id);
            $targetPenjualan->update($request->all());
            return response()->json([
                'id' => '1',
                'message' => 'Target penjualan berhasil diperbarui',
                'data' => $targetPenjualan
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function deleteTargetPenjualan($id)
    {
        try {
            $targetPenjualan = TargetPenjualan::findOrFail($id);
            $targetPenjualan->delete();
            return response()->json([
                'id' => '1',
                'message' => 'Target penjualan berhasil dihapus',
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

    public function listPenjualan()
    {
        try {
            $penjualan = Penjualan::with(['product', 'invoice'])->get();
            if ($penjualan->isEmpty()) {
                return response()->json([
                    'id' => '0',
                    'message' => 'Penjualan tidak ditemukan',
                    'data' => []
                ]);
            }
            return response()->json([
                'id' => '1',
                'message' => 'List Penjualan',
                'data' => $penjualan
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function addPenjualan(Request $request)
    {
        $request->validate([
            'jumlah' => 'required|numeric',
            'total_harga' => 'required|numeric',
            'product_id' => 'required|exists:produks,id',
            'invoice_id' => 'required|exists:invoices,id',
        ]);

        try {
            $penjualan = Penjualan::create($request->all());
            return response()->json([
                'id' => '1',
                'message' => 'Penjualan berhasil ditambahkan',
                'data' => $penjualan
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function updatePenjualan(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'sometimes|required|numeric',
            'total_harga' => 'sometimes|required|numeric',
            'product_id' => 'sometimes|required|exists:produks,id',
            'invoice_id' => 'sometimes|required|exists:invoices,id',
        ]);

        try {
            $penjualan = Penjualan::findOrFail($id);
            $penjualan->update($request->all());
            return response()->json([
                'id' => '1',
                'message' => 'Penjualan berhasil diperbarui',
                'data' => $penjualan
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function deletePenjualan($id)
    {
        try {
            $penjualan = Penjualan::findOrFail($id);
            $penjualan->delete();
            return response()->json([
                'id' => '1',
                'message' => 'Penjualan berhasil dihapus',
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

    public function listInvoices()
    {
        try {
            $invoices = Invoice::with(['penjualans', 'penjualans.product'])->get();
            if ($invoices->isEmpty()) {
                return response()->json([
                    'id' => '0',
                    'message' => 'Invoice tidak ditemukan',
                    'data' => []
                ]);
            }
            return response()->json([
                'id' => '1',
                'message' => 'List Invoice',
                'data' => $invoices
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function addInvoice(Request $request)
    {
        $request->validate([
            'no_invoice' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'total_tagihan' => 'required|numeric',
            'status' => 'required|string|max:50',
        ]);

        try {
            $invoice = Invoice::create($request->all());
            return response()->json([
                'id' => '1',
                'message' => 'Invoice berhasil ditambahkan',
                'data' => $invoice
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function updateInvoice(Request $request, $id)
    {
        $request->validate([
            'no_invoice' => 'sometimes|required|string|max:255',
            'tanggal' => 'sometimes|required|date',
            'total_tagihan' => 'sometimes|required|numeric',
            'status' => 'sometimes|required|string|max:50',
        ]);

        try {
            $invoice = Invoice::findOrFail($id);
            $invoice->update($request->all());
            return response()->json([
                'id' => '1',
                'message' => 'Invoice berhasil diperbarui',
                'data' => $invoice
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id' => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data' => []
            ]);
        }
    }

    public function deleteInvoice($id)
    {
        try {
            $invoice = Invoice::findOrFail($id);
            $invoice->delete();
            return response()->json([
                'id' => '1',
                'message' => 'Invoice berhasil dihapus',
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
