<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Invoice;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\TargetPenjualan;

class ReportController extends Controller
{
    /**
     * Laporan Penjualan Harian (per tanggal)
     * Query: ?start=2025-06-01&end=2025-06-30
     */
    public function laporanHarian(Request $request)
    {
        try {
            $start = $request->query('start', now()->startOfMonth()->toDateString());
            $end   = $request->query('end', now()->endOfMonth()->toDateString());

            $data = Invoice::with(['penjualans.product'])
                ->whereBetween('tanggal', [$start, $end])
                ->get()
                ->groupBy('tanggal')
                ->map(function ($day) {
                    return [
                        'tanggal'         => $day->first()->tanggal,
                        'jumlah_invoice'  => $day->count(),
                        'total_penjualan' => $day->sum('total_tagihan'),
                        'total_qty'       => $day->flatMap->penjualan->sum('jumlah'),
                    ];
                })
                ->values();

            return response()->json([
                'id'      => '1',
                'message' => 'Laporan Harian',
                'data'    => $data,
                'periode' => [$start, $end]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id'      => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data'    => []
            ]);
        }
    }

    /**
     * Laporan Per-Produk (terjual & pendapatan)
     * Query: ?start=2025-06-01&end=2025-06-30
     */
    public function laporanPerProduk(Request $request)
    {
        try {
            $start = $request->query('start', now()->startOfMonth()->toDateString());
            $end   = $request->query('end', now()->endOfMonth()->toDateString());

            $data = Penjualan::with(['product', 'invoice'])
                ->whereHas('invoice', fn($q) => $q->whereBetween('tanggal', [$start, $end]))
                ->select('product_id', DB::raw('SUM(jumlah) as total_qty'), DB::raw('SUM(total_harga) as total_penjualan'))
                ->groupBy('product_id')
                ->get()
                ->map(fn($p) => [
                    'product'         => $p->product->only(['id', 'nama_produk']),
                    'total_qty'       => $p->total_qty,
                    'total_penjualan' => $p->total_penjualan,
                ]);

            return response()->json([
                'id'      => '1',
                'message' => 'Laporan Per-Produk',
                'data'    => $data,
                'periode' => [$start, $end]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id'      => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data'    => []
            ]);
        }
    }

    /**
     * Laporan Per-Kategori (join kategori via produk)
     * Query: ?start=2025-06-01&end=2025-06-30
     */
    public function laporanPerKategori(Request $request)
    {
        try {
            $start = $request->query('start', now()->startOfMonth()->toDateString());
            $end   = $request->query('end', now()->endOfMonth()->toDateString());

            // Hanya ambil yang punya kategori (menghindari null)
            $data = Penjualan::with(['product.kategori', 'invoice'])
                ->whereHas('invoice', fn($q) => $q->whereBetween('tanggal', [$start, $end]))
                ->whereHas('product.kategori') // <--- penting: hanya yang punya kategori
                ->select(
                    'produks.kategori_id',
                    'kategoris.nama_kategori',
                    DB::raw('SUM(penjualans.jumlah) as total_qty'),
                    DB::raw('SUM(penjualans.total_harga) as total_penjualan')
                )
                ->join('produks', 'produks.id', '=', 'penjualans.product_id')
                ->join('kategoris', 'kategoris.id', '=', 'produks.kategori_id')
                ->groupBy('produks.kategori_id')
                ->get()
                ->map(fn($k) => [
                    'kategori'        => $k->nama_kategori,
                    'total_qty'       => $k->total_qty,
                    'total_penjualan' => $k->total_penjualan,
                ]);

            return response()->json([
                'id'      => '1',
                'message' => 'Laporan Per-Kategori',
                'data'    => $data,
                'periode' => [$start, $end]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id'      => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data'    => []
            ]);
        }
    }

    /**
     * Ringkasan Dashboard (total penjualan, qty, invoice hari ini)
     */
    public function dashboardRingkasan()
    {
        try {
            $today = now()->toDateString();

            $totalInvoice = Invoice::whereDate('tanggal', $today)->count();
            $totalPenjualan = Invoice::whereDate('tanggal', $today)->sum('total_tagihan');
            $totalQty = Penjualan::whereHas('invoice', fn($q) => $q->whereDate('tanggal', $today))->sum('jumlah');

            return response()->json([
                'id'      => '1',
                'message' => 'Ringkasan Hari Ini',
                'data'    => [
                    'total_invoice'  => $totalInvoice,
                    'total_penjualan' => $totalPenjualan,
                    'total_qty'      => $totalQty,
                    'tanggal'        => $today
                ]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id'      => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data'    => []
            ]);
        }
    }

    /**
     * Target vs Realisasi (bulan ini)
     */
    public function targetVsRealisasi(Request $request)
    {
        try {
            $bulan = $request->query('bulan', now()->format('Y-m')); // 2025-08

            // Target yang valid (produk masih ada)
            $target = TargetPenjualan::with('product')
                ->where('bulan_tahun', $bulan)
                ->whereHas('product') // <--- penting: hanya yang punya produk
                ->get()
                ->map(fn($t) => [
                    'produk'    => $t->product->nama_produk,
                    'target'    => $t->jumlah_target,
                ]);

            // Realisasi penjualan di bulan yang sama
            $real = Penjualan::with(['product', 'invoice'])
                ->whereHas('invoice', fn($q) => $q->whereMonth('tanggal', substr($bulan, 5, 2))->whereYear('tanggal', substr($bulan, 0, 4)))
                ->select('product_id', DB::raw('SUM(jumlah) as terjual'))
                ->groupBy('product_id')
                ->get()
                ->map(fn($r) => [
                    'produk'    => optional($r->product)->only(['id', 'nama_produk']) ?? ['id' => null, 'nama_produk' => 'Produk Tidak Ditemukan'],
                    'realisasi' => $r->terjual,
                ]);

            // Gabungkan target & realisasi
            $merged = collect($target)->map(function ($t) use ($real) {
                $r = $real->firstWhere('produks.id', $t['produks']['id'] ?? null);
                return [
                    'produk'     => $t['produk'],
                    'target'     => $t['target'],
                    'realisasi'  => $r['realisasi'] ?? 0, // default: realisasi,
                    'persentase' => $t['target'] ? round((($r['realisasi'] ?? 0) / $t['target']) * 100, 2) : 0,
                ];
            });

            return response()->json([
                'id'      => '1',
                'message' => 'Target vs Realisasi',
                'data'    => $merged,
                'bulan'   => $bulan
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'id'      => '0',
                'message' => 'Error: ' . $th->getMessage(),
                'data'    => []
            ]);
        }
    }
}
